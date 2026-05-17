<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Client;
use App\Models\Project;
use App\Models\Activity;
use App\Models\CompanySetting;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('client', 'project');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(12)->withQueryString();

        $summaryStats = [
            'total'   => Invoice::sum('total'),
            'paid'    => Invoice::where('status', 'paid')->sum('total'),
            'pending' => Invoice::whereIn('status', ['sent', 'dp_paid', 'partial'])->sum('remaining'),
            'overdue' => Invoice::where('status', 'overdue')->sum('remaining'),
        ];

        return view('admin.invoices.index', compact('invoices', 'summaryStats'));
    }

    public function create()
    {
        $clients  = Client::where('status', 'active')->orderBy('name')->get();
        $projects = Project::with('client')->whereIn('status', ['pending', 'in_progress'])->orderBy('name')->get();
        return view('admin.invoices.create', compact('clients', 'projects'));
    }

    public function store(Request $request)
    {
        // payment_method dihapus dari validasi — sekarang ambil dari PaymentMethod table
        $validated = $request->validate([
            'client_id'      => 'required|exists:clients,id',
            'project_id'     => 'nullable|exists:projects,id',
            'issue_date'     => 'required|date',
            'due_date'       => 'required|date|after_or_equal:issue_date',
            'tax_percent'    => 'nullable|numeric|min:0|max:100',
            'discount'       => 'nullable|numeric|min:0',
            'dp_paid'        => 'nullable|numeric|min:0',
            'status'         => 'required|in:draft,sent,dp_paid,partial,paid,overdue,cancelled',
            'notes'          => 'nullable|string',
            'paid_date'      => 'nullable|date',
            'items'          => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:1',
            'items.*.unit'        => 'nullable|string',
            'items.*.price'       => 'required|numeric|min:0',
        ]);

        // Calculate totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['price'];
        }

        $taxPercent = $request->tax_percent ?? 0;
        $taxAmount  = ($subtotal * $taxPercent) / 100;
        $discount   = $request->discount ?? 0;
        $total      = $subtotal + $taxAmount - $discount;
        $dpPaid     = $request->dp_paid ?? 0;
        $remaining  = $total - $dpPaid;

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateNumber(),
            'client_id'      => $request->client_id,
            'project_id'     => $request->project_id,
            'issue_date'     => $request->issue_date,
            'due_date'       => $request->due_date,
            'subtotal'       => $subtotal,
            'tax_percent'    => $taxPercent,
            'tax_amount'     => $taxAmount,
            'discount'       => $discount,
            'total'          => $total,
            'dp_paid'        => $dpPaid,
            'remaining'      => $remaining,
            'status'         => $request->status,
            'notes'          => $request->notes,
            'payment_method' => null, // legacy field — sekarang ambil dari payment_methods table
            'paid_date'      => $request->paid_date,
            'created_by'     => auth()->id(),
        ]);

        // Create items
        foreach ($request->items as $item) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => $item['description'],
                'quantity'    => $item['quantity'],
                'unit'        => $item['unit'] ?? 'item',
                'price'       => $item['price'],
                'total'       => $item['quantity'] * $item['price'],
            ]);
        }

        Activity::log('invoice_created', "Invoice dibuat: {$invoice->invoice_number}", '', $invoice);

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} berhasil dibuat!");
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'items', 'creator']);
        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('items');
        $clients  = Client::where('status', 'active')->orderBy('name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        return view('admin.invoices.edit', compact('invoice', 'clients', 'projects'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'issue_date'  => 'required|date',
            'due_date'    => 'required|date',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'discount'    => 'nullable|numeric|min:0',
            'dp_paid'     => 'nullable|numeric|min:0',
            'status'      => 'required|in:draft,sent,dp_paid,partial,paid,overdue,cancelled',
            'items'       => 'required|array|min:1',
        ]);

        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['price'];
        }
        $taxPercent = $request->tax_percent ?? 0;
        $taxAmount  = ($subtotal * $taxPercent) / 100;
        $discount   = $request->discount ?? 0;
        $total      = $subtotal + $taxAmount - $discount;
        $dpPaid     = $request->dp_paid ?? 0;
        $remaining  = $total - $dpPaid;

        $invoice->update([
            'client_id'   => $request->client_id,
            'project_id'  => $request->project_id,
            'issue_date'  => $request->issue_date,
            'due_date'    => $request->due_date,
            'subtotal'    => $subtotal,
            'tax_percent' => $taxPercent,
            'tax_amount'  => $taxAmount,
            'discount'    => $discount,
            'total'       => $total,
            'dp_paid'     => $dpPaid,
            'remaining'   => $remaining,
            'status'      => $request->status,
            'notes'       => $request->notes,
            'paid_date'   => $request->paid_date,
        ]);

        $invoice->items()->delete();
        foreach ($request->items as $item) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'description' => $item['description'],
                'quantity'    => $item['quantity'],
                'unit'        => $item['unit'] ?? 'item',
                'price'       => $item['price'],
                'total'       => $item['quantity'] * $item['price'],
            ]);
        }

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} berhasil diperbarui!");
    }

    public function destroy(Invoice $invoice)
    {
        $number = $invoice->invoice_number;
        $invoice->items()->delete();
        $invoice->delete();
        return redirect()->route('admin.invoices.index')
            ->with('success', "Invoice {$number} berhasil dihapus.");
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        $request->validate(['status' => 'required|in:draft,sent,dp_paid,partial,paid,overdue,cancelled']);
        $invoice->update(['status' => $request->status]);
        if ($request->status === 'paid') {
            $invoice->update(['paid_date' => now()->toDateString(), 'remaining' => 0]);
            Activity::log('invoice_paid', "Invoice lunas: {$invoice->invoice_number}", '', $invoice);
        }
        return back()->with('success', 'Status invoice berhasil diperbarui.');
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'items', 'creator']);
        $company = CompanySetting::getInstance();
        // Fetch metode pembayaran aktif untuk tampil di PDF
        $paymentMethods = PaymentMethod::active()->ordered()->get();

        $pdf = Pdf::loadView('admin.invoices.pdf', compact('invoice', 'company', 'paymentMethods'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("Invoice-{$invoice->invoice_number}.pdf");
    }
}
