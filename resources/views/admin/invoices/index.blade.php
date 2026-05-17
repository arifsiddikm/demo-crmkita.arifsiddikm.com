@extends('layouts.admin')
@section('title', 'Invoice')
@section('page-title', 'Manajemen Invoice')
@section('breadcrumb', 'CRMKita › Invoice')

@section('content')
{{-- Summary Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;">
    @foreach([
        ['label'=>'Total Invoice','value'=>'Rp '.number_format($summaryStats['total'],0,',','.'),'icon'=>'💰','color'=>'#dbeafe'],
        ['label'=>'Sudah Lunas','value'=>'Rp '.number_format($summaryStats['paid'],0,',','.'),'icon'=>'✅','color'=>'#dcfce7'],
        ['label'=>'Pending','value'=>'Rp '.number_format($summaryStats['pending'],0,',','.'),'icon'=>'⏳','color'=>'#fef9c3'],
        ['label'=>'Jatuh Tempo','value'=>'Rp '.number_format($summaryStats['overdue'],0,',','.'),'icon'=>'⚠️','color'=>'#fee2e2'],
    ] as $s)
    <div class="stat-card" style="padding:16px 18px;">
        <div class="stat-card-icon" style="background:{{ $s['color'] }};margin-bottom:10px;">{{ $s['icon'] }}</div>
        <div style="font-size:16px;font-weight:800;color:#0f172a;">{{ $s['value'] }}</div>
        <div style="font-size:12px;color:#64748b;font-weight:500;margin-top:3px;">{{ $s['label'] }}</div>
    </div>
    @endforeach
</div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <div style="font-size:14px;color:#64748b;">Total <strong>{{ $invoices->total() }}</strong> invoice</div>
    <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat Invoice
    </a>
</div>

<div class="card" style="margin-bottom:16px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <div style="flex:1;min-width:180px;">
                <label class="form-label" style="margin-bottom:4px;">Cari</label>
                <input type="text" name="search" class="form-input" placeholder="No. invoice, nama klien..." value="{{ request('search') }}">
            </div>
            <div style="min-width:150px;">
                <label class="form-label" style="margin-bottom:4px;">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach(['draft'=>'Draft','sent'=>'Terkirim','dp_paid'=>'DP Dibayar','partial'=>'Sebagian','paid'=>'Lunas','overdue'=>'Jatuh Tempo','cancelled'=>'Batal'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['search','status']))<a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead><tr><th>Nomor Invoice</th><th>Klien</th><th>Projek</th><th>Jatuh Tempo</th><th>Total</th><th>Status</th><th style="text-align:right;">Aksi</th></tr></thead>
            <tbody>
            @forelse($invoices as $inv)
            @php $c=['paid'=>'green','dp_paid'=>'blue','sent'=>'purple','overdue'=>'red','cancelled'=>'gray','draft'=>'gray','partial'=>'yellow']; @endphp
            <tr>
                <td><a href="{{ route('admin.invoices.show',$inv) }}" style="font-weight:700;color:#3b82f6;text-decoration:none;font-size:13px;">{{ $inv->invoice_number }}</a><div style="font-size:11px;color:#94a3b8;">{{ $inv->issue_date->format('d M Y') }}</div></td>
                <td style="font-size:13px;font-weight:500;">{{ $inv->client->name??'-' }}</td>
                <td style="font-size:12px;color:#64748b;">{{ $inv->project->name??'-' }}</td>
                <td style="font-size:13px;color:{{ $inv->due_date->isPast()&&$inv->status!='paid'?'#ef4444':'#374151' }}">{{ $inv->due_date->format('d M Y') }}</td>
                <td style="font-size:13px;font-weight:700;">Rp {{ number_format($inv->total,0,',','.') }}</td>
                <td><span class="badge badge-{{ $c[$inv->status]??'gray' }}">{{ $inv->status_label }}</span></td>
                <td style="text-align:right;">
                    <div style="display:flex;gap:6px;justify-content:flex-end;">
                        <a href="{{ route('admin.invoices.show',$inv) }}" class="btn btn-ghost btn-xs">Detail</a>
                        <a href="{{ route('admin.invoices.pdf',$inv) }}" class="btn btn-success btn-xs" target="_blank">PDF</a>
                        <form id="del-inv-{{ $inv->id }}" action="{{ route('admin.invoices.destroy',$inv) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('del-inv-{{ $inv->id }}','{{ addslashes($inv->invoice_number) }}')" class="btn btn-danger btn-xs">Hapus</button>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:40px;color:#94a3b8;"><div style="font-size:32px;margin-bottom:8px;">🧾</div>Belum ada invoice</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($invoices->hasPages())<div style="margin-top:20px;display:flex;justify-content:center;">{{ $invoices->links() }}</div>@endif
@endsection
