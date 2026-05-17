@extends('layouts.admin')
@section('title', 'Data Projek')
@section('page-title', 'Data Projek')
@section('breadcrumb', 'CRMKita › Data Projek')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div style="font-size:14px;color:#64748b;">Total <strong>{{ $projects->total() }}</strong> projek</div>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Projek
    </a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div style="flex:1;min-width:200px;">
                <label class="form-label" style="margin-bottom:4px;">Cari Projek</label>
                <input type="text" name="search" class="form-input" placeholder="Nama projek, kode, klien..." value="{{ request('search') }}">
            </div>
            <div style="min-width:160px;">
                <label class="form-label" style="margin-bottom:4px;">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Menunggu</option>
                    <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>Berjalan</option>
                    <option value="revision" {{ request('status')=='revision'?'selected':'' }}>Revisi</option>
                    <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Selesai</option>
                    <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Dibatalkan</option>
                </select>
            </div>
            <div style="min-width:160px;">
                <label class="form-label" style="margin-bottom:4px;">Klien</label>
                <select name="client_id" class="form-select">
                    <option value="">Semua Klien</option>
                    @foreach($clients as $c)
                    <option value="{{ $c->id }}" {{ request('client_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['search','status','client_id']))
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Projek</th>
                    <th>Klien</th>
                    <th>Progress</th>
                    <th>Nilai</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $proj)
                @php $statusColors=['pending'=>'yellow','in_progress'=>'blue','revision'=>'purple','completed'=>'green','cancelled'=>'gray']; @endphp
                <tr>
                    <td>
                        <a href="{{ route('admin.projects.show', $proj) }}" style="font-size:14px;font-weight:700;color:#0f172a;text-decoration:none;">{{ $proj->name }}</a>
                        <div style="font-size:11px;color:#94a3b8;font-family:'DM Mono',monospace;">{{ $proj->project_code }}</div>
                    </td>
                    <td>
                        @if($proj->client)
                        <a href="{{ route('admin.clients.show', $proj->client) }}" style="font-size:13px;color:#3b82f6;text-decoration:none;font-weight:500;">{{ $proj->client->name }}</a>
                        @else <span style="color:#94a3b8;font-size:13px;">-</span>
                        @endif
                    </td>
                    <td style="min-width:120px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="progress-bar" style="flex:1;">
                                <div class="progress-fill" style="width:{{ $proj->progress }}%;background:{{ $proj->status=='completed' ? '#10b981' : 'var(--accent)' }};"></div>
                            </div>
                            <span style="font-size:12px;font-weight:600;color:#374151;">{{ $proj->progress }}%</span>
                        </div>
                    </td>
                    <td style="font-size:13px;font-weight:600;">Rp {{ number_format($proj->value,0,',','.') }}</td>
                    <td style="font-size:13px;">
                        @if($proj->deadline)
                            <span style="color:{{ $proj->deadline->isPast() && $proj->status!='completed' ? '#ef4444' : '#374151' }}">
                                {{ $proj->deadline->format('d M Y') }}
                            </span>
                        @else - @endif
                    </td>
                    <td><span class="badge badge-{{ $statusColors[$proj->status]??'gray' }}">{{ $proj->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div style="display:flex;gap:6px;justify-content:flex-end;">
                            <a href="{{ route('admin.projects.show', $proj) }}" class="btn btn-ghost btn-xs">Detail</a>
                            <a href="{{ route('admin.projects.edit', $proj) }}" class="btn btn-secondary btn-xs">Edit</a>
                            <form id="del-proj-{{ $proj->id }}" action="{{ route('admin.projects.destroy', $proj) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                            <button onclick="confirmDelete('del-proj-{{ $proj->id }}','{{ addslashes($proj->name) }}')" class="btn btn-danger btn-xs">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:#94a3b8;">
                    <div style="font-size:32px;margin-bottom:8px;">📁</div>
                    <div>Belum ada projek. <a href="{{ route('admin.projects.create') }}" style="color:#3b82f6;">Tambah sekarang</a></div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($projects->hasPages())
<div style="margin-top:20px;display:flex;justify-content:center;">{{ $projects->links() }}</div>
@endif
@endsection
