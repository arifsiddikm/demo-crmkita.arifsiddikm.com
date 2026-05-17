@extends('layouts.admin')
@section('title', $client->name)
@section('page-title', $client->name)
@section('breadcrumb', 'CRMKita › Data Klien › Detail')

@section('content')
@php $statusColors = ['active'=>'green','inactive'=>'gray','prospect'=>'blue']; @endphp
<div style="display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:flex-start;">
    {{-- Left: Profile Card --}}
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body" style="text-align:center;padding:28px 24px;">
                <img src="{{ $client->avatar_url }}" alt="{{ $client->name }}"
                     style="width:88px;height:88px;border-radius:16px;object-fit:cover;margin:0 auto 14px;border:3px solid #e2e8f0;">
                <div style="font-size:18px;font-weight:800;color:#0f172a;margin-bottom:4px;">{{ $client->name }}</div>
                @if($client->company_name)
                <div style="font-size:13px;color:#64748b;margin-bottom:8px;">{{ $client->company_name }}{{ $client->company_position ? ' · '.$client->company_position : '' }}</div>
                @endif
                <span class="badge badge-{{ $statusColors[$client->status] ?? 'gray' }}">
                    {{ ['active'=>'Aktif','inactive'=>'Nonaktif','prospect'=>'Prospek'][$client->status] ?? $client->status }}
                </span>
            </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><div class="card-title">📞 Kontak & Info</div></div>
            <div class="card-body">
                @foreach([
                    ['icon'=>'📧','label'=>'Email','value'=>$client->email],
                    ['icon'=>'📱','label'=>'Telepon','value'=>$client->phone],
                    ['icon'=>'🪪','label'=>'NIK','value'=>$client->nik],
                    ['icon'=>'📍','label'=>'Kota','value'=>$client->city],
                    ['icon'=>'🏢','label'=>'NPWP','value'=>$client->npwp],
                ] as $info)
                @if($info['value'])
                <div style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                    <span>{{ $info['icon'] }}</span>
                    <div>
                        <div style="color:#94a3b8;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">{{ $info['label'] }}</div>
                        <div style="color:#0f172a;font-weight:500;margin-top:1px;">{{ $info['value'] }}</div>
                    </div>
                </div>
                @endif
                @endforeach
                @if($client->address)
                <div style="display:flex;gap:10px;padding:8px 0;font-size:13px;">
                    <span>🏠</span>
                    <div>
                        <div style="color:#94a3b8;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Alamat</div>
                        <div style="color:#0f172a;font-weight:500;margin-top:1px;">{{ $client->address }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">Edit Klien</a>
            <form id="del-{{ $client->id }}" action="{{ route('admin.clients.destroy', $client) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
            <button onclick="confirmDelete('del-{{ $client->id }}','{{ addslashes($client->name) }}')" class="btn btn-danger btn-sm btn-icon">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Right: Tabs --}}
    <div>
        {{-- Stats Row --}}
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px;">
            <div class="stat-card" style="padding:16px 20px;">
                <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ $client->projects->count() }}</div>
                <div style="font-size:13px;color:#64748b;font-weight:500;">Total Projek</div>
            </div>
            <div class="stat-card" style="padding:16px 20px;">
                <div style="font-size:24px;font-weight:800;color:#0f172a;">{{ $client->invoices->count() }}</div>
                <div style="font-size:13px;color:#64748b;font-weight:500;">Total Invoice</div>
            </div>
            <div class="stat-card" style="padding:16px 20px;">
                <div style="font-size:20px;font-weight:800;color:#10b981;">Rp {{ number_format($client->total_revenue,0,',','.') }}</div>
                <div style="font-size:13px;color:#64748b;font-weight:500;">Total Revenue</div>
            </div>
        </div>

        {{-- Projects --}}
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div class="card-title">📁 Projek ({{ $client->projects->count() }})</div>
                <a href="{{ route('admin.projects.create') }}?client_id={{ $client->id }}" class="btn btn-primary btn-xs">+ Projek Baru</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if($client->projects->isEmpty())
                <div style="text-align:center;padding:24px;color:#94a3b8;font-size:14px;">Belum ada projek</div>
                @else
                <table class="data-table">
                    <thead><tr><th>Nama Projek</th><th>Status</th><th>Deadline</th><th>Nilai</th><th></th></tr></thead>
                    <tbody>
                    @foreach($client->projects as $proj)
                    @php $pColors=['pending'=>'yellow','in_progress'=>'blue','revision'=>'purple','completed'=>'green','cancelled'=>'gray']; @endphp
                    <tr>
                        <td><a href="{{ route('admin.projects.show', $proj) }}" style="color:#3b82f6;font-weight:600;text-decoration:none;font-size:13px;">{{ $proj->name }}</a><div style="font-size:11px;color:#94a3b8;">{{ $proj->project_code }}</div></td>
                        <td><span class="badge badge-{{ $pColors[$proj->status]??'gray' }}">{{ $proj->status_label }}</span></td>
                        <td style="font-size:13px;">{{ $proj->deadline?->format('d M Y') ?? '-' }}</td>
                        <td style="font-size:13px;font-weight:600;">Rp {{ number_format($proj->value,0,',','.') }}</td>
                        <td><a href="{{ route('admin.projects.show', $proj) }}" class="btn btn-ghost btn-xs">Detail</a></td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- Invoices --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">🧾 Invoice ({{ $client->invoices->count() }})</div>
                <a href="{{ route('admin.invoices.create') }}?client_id={{ $client->id }}" class="btn btn-primary btn-xs">+ Invoice Baru</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if($client->invoices->isEmpty())
                <div style="text-align:center;padding:24px;color:#94a3b8;font-size:14px;">Belum ada invoice</div>
                @else
                <table class="data-table">
                    <thead><tr><th>Nomor</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach($client->invoices as $inv)
                    @php $iColors=['paid'=>'green','dp_paid'=>'blue','sent'=>'purple','overdue'=>'red','cancelled'=>'gray','draft'=>'gray','partial'=>'yellow']; @endphp
                    <tr>
                        <td style="font-size:13px;font-weight:600;color:#3b82f6;">{{ $inv->invoice_number }}</td>
                        <td style="font-size:13px;">{{ $inv->issue_date->format('d M Y') }}</td>
                        <td style="font-size:13px;font-weight:600;">Rp {{ number_format($inv->total,0,',','.') }}</td>
                        <td><span class="badge badge-{{ $iColors[$inv->status]??'gray' }}">{{ $inv->status_label }}</span></td>
                        <td><a href="{{ route('admin.invoices.show', $inv) }}" class="btn btn-ghost btn-xs">Detail</a></td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
