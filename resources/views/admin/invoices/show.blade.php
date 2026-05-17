@extends('layouts.admin')
@section('title', $invoice->invoice_number)
@section('page-title', 'Detail Invoice')
@section('breadcrumb', 'CRMKita › Invoice › '.$invoice->invoice_number)

@section('content')
@php $statusColors=['paid'=>'green','dp_paid'=>'blue','sent'=>'purple','overdue'=>'red','cancelled'=>'gray','draft'=>'gray','partial'=>'yellow']; @endphp

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('admin.invoices.pdf', $invoice) }}" class="btn btn-success" target="_blank">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Download PDF
        </a>
        <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-secondary">Edit Invoice</a>
        <form id="del-inv" action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
        <button onclick="confirmDelete('del-inv','{{ addslashes($invoice->invoice_number) }}')" class="btn btn-danger">Hapus</button>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:flex-start;">
    {{-- Invoice Preview --}}
    <div class="card">
        <div class="card-body" style="padding:32px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:32px;">
                <div>
                    <div style="font-size:28px;font-weight:900;color:#0f172a;letter-spacing:-1px;">INVOICE</div>
                    <div style="font-size:14px;color:#64748b;margin-top:4px;">{{ $invoice->invoice_number }}</div>
                </div>
                <div style="text-align:right;">
                    <span class="badge badge-{{ $statusColors[$invoice->status]??'gray' }}" style="font-size:13px;padding:6px 14px;">{{ $invoice->status_label }}</span>
                    <div style="font-size:12px;color:#94a3b8;margin-top:8px;">Diterbitkan: {{ $invoice->issue_date->format('d M Y') }}</div>
                    <div style="font-size:12px;color:#94a3b8;">Jatuh Tempo: <span style="color:{{ $invoice->due_date->isPast()&&$invoice->status!='paid'?'#ef4444':'inherit' }}">{{ $invoice->due_date->format('d M Y') }}</span></div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:32px;">
                <div>
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Dari</div>
                    <div style="font-size:14px;font-weight:700;color:#0f172a;">CRMKita</div>
                    <div style="font-size:13px;color:#64748b;">{{ auth()->user()->name }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Kepada</div>
                    <div style="font-size:14px;font-weight:700;color:#0f172a;">{{ $invoice->client->name }}</div>
                    @if($invoice->client->company_name)<div style="font-size:13px;color:#64748b;">{{ $invoice->client->company_name }}</div>@endif
                    @if($invoice->client->email)<div style="font-size:13px;color:#64748b;">{{ $invoice->client->email }}</div>@endif
                    @if($invoice->client->phone)<div style="font-size:13px;color:#64748b;">{{ $invoice->client->phone }}</div>@endif
                    @if($invoice->client->address)<div style="font-size:13px;color:#64748b;">{{ $invoice->client->address }}</div>@endif
                </div>
            </div>

            @if($invoice->project)
            <div style="background:#f0f9ff;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#0369a1;border:1px solid #bae6fd;">
                📁 Projek: <strong>{{ $invoice->project->name }}</strong> ({{ $invoice->project->project_code }})
            </div>
            @endif

            {{-- Items Table --}}
            <table style="width:100%;border-collapse:collapse;margin-bottom:20px;">
                <thead>
                    <tr style="border-bottom:2px solid #e8edf3;">
                        <th style="text-align:left;padding:10px 0;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;">Deskripsi</th>
                        <th style="text-align:center;padding:10px 8px;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;width:60px;">Qty</th>
                        <th style="text-align:center;padding:10px 8px;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;width:80px;">Satuan</th>
                        <th style="text-align:right;padding:10px 0;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;width:130px;">Harga</th>
                        <th style="text-align:right;padding:10px 0;font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;width:130px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:12px 0;font-size:14px;color:#0f172a;">{{ $item->description }}</td>
                        <td style="padding:12px 8px;font-size:13px;color:#64748b;text-align:center;">{{ $item->quantity }}</td>
                        <td style="padding:12px 8px;font-size:13px;color:#64748b;text-align:center;">{{ $item->unit }}</td>
                        <td style="padding:12px 0;font-size:13px;color:#374151;text-align:right;">Rp {{ number_format($item->price,0,',','.') }}</td>
                        <td style="padding:12px 0;font-size:13px;font-weight:600;color:#0f172a;text-align:right;">Rp {{ number_format($item->total,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Summary --}}
            <div style="display:flex;justify-content:flex-end;">
                <div style="width:280px;">
                    @foreach([
                        ['Subtotal', 'Rp '.number_format($invoice->subtotal,0,',','.')],
                        ['PPN ('.$invoice->tax_percent.'%)', 'Rp '.number_format($invoice->tax_amount,0,',','.')],
                        ['Diskon', '- Rp '.number_format($invoice->discount,0,',','.')],
                    ] as [$l,$v])
                    <div style="display:flex;justify-content:space-between;padding:5px 0;font-size:13px;color:#64748b;">
                        <span>{{ $l }}</span><span>{{ $v }}</span>
                    </div>
                    @endforeach
                    <div style="border-top:2px solid #e8edf3;margin:8px 0;padding-top:10px;display:flex;justify-content:space-between;font-size:17px;font-weight:800;color:#0f172a;">
                        <span>TOTAL</span><span>Rp {{ number_format($invoice->total,0,',','.') }}</span>
                    </div>
                    @if($invoice->dp_paid > 0)
                    <div style="display:flex;justify-content:space-between;padding:5px 0;font-size:13px;color:#10b981;font-weight:600;">
                        <span>DP Dibayar</span><span>- Rp {{ number_format($invoice->dp_paid,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:14px;font-weight:700;color:#ef4444;">
                        <span>Sisa Tagihan</span><span>Rp {{ number_format($invoice->remaining,0,',','.') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            @if($invoice->notes)
            <div style="margin-top:24px;padding:14px 16px;background:#f8fafc;border-radius:10px;font-size:13px;color:#64748b;border-left:3px solid var(--accent);">
                <strong>Catatan:</strong> {{ $invoice->notes }}
            </div>
            @endif
        </div>
    </div>

    {{-- Right Panel --}}
    <div>
        {{-- Update Status --}}
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><div class="card-title">⚡ Update Status</div></div>
            <div class="card-body">
                <form action="{{ route('admin.invoices.status', $invoice) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label class="form-label">Status Invoice</label>
                        <select name="status" class="form-select">
                            @foreach(['draft'=>'Draft','sent'=>'Terkirim','dp_paid'=>'DP Dibayar','partial'=>'Bayar Sebagian','paid'=>'Lunas','overdue'=>'Jatuh Tempo','cancelled'=>'Dibatalkan'] as $val=>$label)
                            <option value="{{ $val }}" {{ $invoice->status==$val?'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">Update Status</button>
                </form>
            </div>
        </div>

        {{-- Info --}}
        <div class="card">
            <div class="card-header"><div class="card-title">ℹ️ Info</div></div>
            <div class="card-body">
                @foreach([
                    ['Klien', $invoice->client->name??'-'],
                    ['Projek', $invoice->project->name??'-'],
                    ['Metode Bayar', $invoice->payment_method??'-'],
                    ['Tgl Bayar', $invoice->paid_date?$invoice->paid_date->format('d M Y'):'-'],
                    ['Dibuat oleh', $invoice->creator->name??'-'],
                    ['Dibuat', $invoice->created_at->format('d M Y H:i')],
                ] as [$l,$v])
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                    <span style="color:#64748b;">{{ $l }}</span>
                    <span style="font-weight:500;color:#0f172a;">{{ $v }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
