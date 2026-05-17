<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Spk;
use App\Models\Client;
use App\Models\Project;
use App\Models\Activity;
use App\Models\CompanySetting;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SpkController extends Controller
{
    public function index(Request $request)
    {
        $query = Spk::with('client', 'project');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('spk_number', 'like', "%{$s}%")
                  ->orWhere('project_name', 'like', "%{$s}%")
                  ->orWhere('client_name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $spkList = $query->latest()->paginate(12)->withQueryString();
        return view('admin.spk.index', compact('spkList'));
    }

    public function create()
    {
        $clients  = Client::where('status', 'active')->orderBy('name')->get();
        $projects = Project::with('client')->whereIn('status', ['pending', 'in_progress'])->orderBy('name')->get();
        $company  = CompanySetting::getInstance();
        return view('admin.spk.create', compact('clients', 'projects', 'company'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id'           => 'required|exists:clients,id',
            'project_id'          => 'nullable|exists:projects,id',
            'spk_date'            => 'required|date',
            'start_date'          => 'nullable|date',
            'end_date'            => 'nullable|date|after_or_equal:start_date',
            'client_name'         => 'required|string|max:150',
            'project_name'        => 'required|string|max:200',
            'project_value'       => 'required|numeric|min:0',
            'project_description' => 'nullable|string',
            'deliverables'        => 'nullable|string',
            'terms_conditions'    => 'nullable|string',
            'payment_terms'       => 'nullable|string',
            'job_type'            => 'nullable|string|max:150',
            'duration_days'       => 'nullable|integer|min:1|max:3650',
            'revision_count'      => 'nullable|integer|min:0|max:20',
            'signed_by_company'   => 'nullable|string|max:150',
            'status'              => 'required|in:draft,sent,signed,active,completed,cancelled',
        ]);

        $data = $request->all();
        $data['spk_number']     = Spk::generateNumber();
        $data['created_by']     = auth()->id();
        $data['job_type']       = $request->job_type ?: 'Jasa Pembuatan Website';
        $data['duration_days']  = $request->duration_days ?: 30;
        $data['revision_count'] = $request->revision_count ?? 2;

        // Auto-fill from client if not set
        if ($request->client_id) {
            $client = Client::find($request->client_id);
            $data['client_nik']     = $data['client_nik']     ?? $client->nik;
            $data['client_address'] = $data['client_address'] ?? $client->address;
            $data['client_phone']   = $data['client_phone']   ?? $client->phone;
        }

        // Company default signature
        $company = CompanySetting::getInstance();
        $data['company_signature'] = $company->signature_image;

        $spk = Spk::create($data);

        Activity::log('spk_created', "SPK dibuat: {$spk->spk_number}", '', $spk);

        return redirect()->route('admin.spk.show', $spk)
            ->with('success', "SPK {$spk->spk_number} berhasil dibuat!");
    }

    public function show(Spk $spk)
    {
        $spk->load(['client', 'project', 'creator']);
        return view('admin.spk.show', compact('spk'));
    }

    public function edit(Spk $spk)
    {
        $clients  = Client::where('status', 'active')->orderBy('name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        $company  = CompanySetting::getInstance();
        return view('admin.spk.edit', compact('spk', 'clients', 'projects', 'company'));
    }

    public function update(Request $request, Spk $spk)
    {
        $request->validate([
            'spk_date'       => 'required|date',
            'client_name'    => 'required|string|max:150',
            'project_name'   => 'required|string|max:200',
            'project_value'  => 'required|numeric|min:0',
            'job_type'       => 'nullable|string|max:150',
            'duration_days'  => 'nullable|integer|min:1|max:3650',
            'revision_count' => 'nullable|integer|min:0|max:20',
            'status'         => 'required|in:draft,sent,signed,active,completed,cancelled',
        ]);

        $spk->update($request->all());
        return redirect()->route('admin.spk.show', $spk)
            ->with('success', "SPK {$spk->spk_number} berhasil diperbarui!");
    }

    public function destroy(Spk $spk)
    {
        $number = $spk->spk_number;
        $spk->delete();
        return redirect()->route('admin.spk.index')
            ->with('success', "SPK {$number} berhasil dihapus.");
    }

    public function downloadPdf(Spk $spk)
    {
        $spk->load(['client', 'project', 'creator']);
        $company = CompanySetting::getInstance();
        // Fetch metode pembayaran aktif untuk Pasal 3 (Biaya & Pembayaran)
        $paymentMethods = PaymentMethod::active()->ordered()->get();

        $pdf = Pdf::loadView('admin.spk.pdf', compact('spk', 'company', 'paymentMethods'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("SPK-{$spk->spk_number}.pdf");
    }
}
