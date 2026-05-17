@extends('layouts.admin')
@section('title', $project->name)
@section('page-title', $project->name)
@section('breadcrumb', 'CRMKita › Data Projek › Detail')

@section('content')
@php $statusColors=['pending'=>'yellow','in_progress'=>'blue','revision'=>'purple','completed'=>'green','cancelled'=>'gray']; @endphp
<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:flex-start;">
    {{-- Left Panel --}}
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <span class="badge badge-{{ $statusColors[$project->status]??'gray' }}" style="font-size:12px;">{{ $project->status_label }}</span>
                    <span style="font-size:11px;color:#94a3b8;font-family:monospace;">{{ $project->project_code }}</span>
                </div>
                <div style="font-size:17px;font-weight:800;color:#0f172a;margin-bottom:12px;line-height:1.3;">{{ $project->name }}</div>

                <div style="margin-bottom:16px;">
                    <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Progress</div>
                    <div class="progress-bar" style="height:8px;">
                        <div class="progress-fill" style="width:{{ $project->progress }}%;background:{{ $project->status=='completed'?'#10b981':'var(--accent)' }};"></div>
                    </div>
                    <div style="text-align:right;font-size:12px;font-weight:700;color:#374151;margin-top:4px;">{{ $project->progress }}%</div>
                </div>

                @foreach([
                    ['label'=>'Nilai Projek','value'=>'Rp '.number_format($project->value,0,',','.'),'bold'=>true,'color'=>'#0f172a'],
                    ['label'=>'DP / Uang Muka','value'=>'Rp '.number_format($project->dp_amount,0,',','.'),'bold'=>false],
                    ['label'=>'Klien','value'=>$project->client->name??'-','bold'=>false,'link'=>$project->client?route('admin.clients.show',$project->client):null],
                    ['label'=>'Mulai','value'=>$project->start_date?$project->start_date->format('d M Y'):'-','bold'=>false],
                    ['label'=>'Deadline','value'=>$project->deadline?$project->deadline->format('d M Y'):'-','bold'=>false,'red'=>$project->deadline&&$project->deadline->isPast()&&$project->status!='completed'],
                    ['label'=>'Selesai','value'=>$project->completed_date?$project->completed_date->format('d M Y'):'-','bold'=>false],
                ] as $info)
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                    <span style="color:#64748b;font-weight:500;">{{ $info['label'] }}</span>
                    @if(isset($info['link']) && $info['link'])
                    <a href="{{ $info['link'] }}" style="color:#3b82f6;font-weight:600;text-decoration:none;">{{ $info['value'] }}</a>
                    @else
                    <span style="font-weight:{{ $info['bold']??false ?'800':'600' }};color:{{ ($info['red']??false)?'#ef4444':($info['color']??'#0f172a') }};">{{ $info['value'] }}</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:8px;">
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-primary btn-sm" style="justify-content:center;">Edit Projek</a>
            <a href="{{ route('admin.invoices.create') }}?project_id={{ $project->id }}" class="btn btn-secondary btn-sm" style="justify-content:center;">+ Buat Invoice</a>
            <a href="{{ route('admin.spk.create') }}?project_id={{ $project->id }}" class="btn btn-secondary btn-sm" style="justify-content:center;">+ Buat SPK</a>
            <form id="del-proj-{{ $project->id }}" action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
            <button onclick="confirmDelete('del-proj-{{ $project->id }}','{{ addslashes($project->name) }}')" class="btn btn-danger btn-sm" style="justify-content:center;">Hapus Projek</button>
        </div>
    </div>

    {{-- Right Panel --}}
    <div>
        @if($project->description)
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><div class="card-title">📝 Deskripsi</div></div>
            <div class="card-body" style="font-size:14px;color:#374151;line-height:1.7;">{!! $project->description !!}</div>
        </div>
        @endif

        @if($project->scope_of_work)
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><div class="card-title">📋 Lingkup Pekerjaan</div></div>
            <div class="card-body" style="font-size:14px;color:#374151;line-height:1.7;">{!! $project->scope_of_work !!}</div>
        </div>
        @endif

        {{-- Invoices --}}
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div class="card-title">🧾 Invoice ({{ $project->invoices->count() }})</div>
                <a href="{{ route('admin.invoices.create') }}?project_id={{ $project->id }}" class="btn btn-primary btn-xs">+ Invoice</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if($project->invoices->isEmpty())
                <div style="text-align:center;padding:24px;color:#94a3b8;font-size:14px;">Belum ada invoice untuk projek ini</div>
                @else
                <table class="data-table">
                    <thead><tr><th>Nomor</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach($project->invoices as $inv)
                    @php $iC=['paid'=>'green','dp_paid'=>'blue','sent'=>'purple','overdue'=>'red','cancelled'=>'gray','draft'=>'gray','partial'=>'yellow']; @endphp
                    <tr>
                        <td style="font-size:13px;font-weight:600;color:#3b82f6;">{{ $inv->invoice_number }}</td>
                        <td style="font-size:13px;font-weight:600;">Rp {{ number_format($inv->total,0,',','.') }}</td>
                        <td><span class="badge badge-{{ $iC[$inv->status]??'gray' }}">{{ $inv->status_label }}</span></td>
                        <td><a href="{{ route('admin.invoices.show', $inv) }}" class="btn btn-ghost btn-xs">Detail</a></td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        {{-- SPK --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">📄 SPK ({{ $project->spk->count() }})</div>
                <a href="{{ route('admin.spk.create') }}?project_id={{ $project->id }}" class="btn btn-primary btn-xs">+ SPK</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if($project->spk->isEmpty())
                <div style="text-align:center;padding:24px;color:#94a3b8;font-size:14px;">Belum ada SPK untuk projek ini</div>
                @else
                <table class="data-table">
                    <thead><tr><th>Nomor SPK</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach($project->spk as $s)
                    <tr>
                        <td style="font-size:13px;font-weight:600;color:#3b82f6;">{{ $s->spk_number }}</td>
                        <td style="font-size:13px;">{{ $s->spk_date->format('d M Y') }}</td>
                        <td><span class="badge badge-blue">{{ $s->status_label }}</span></td>
                        <td><a href="{{ route('admin.spk.show', $s) }}" class="btn btn-ghost btn-xs">Detail</a></td>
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
