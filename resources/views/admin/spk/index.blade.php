@extends('layouts.admin')
@section('title', 'Kelola SPK')
@section('page-title', 'Kelola SPK')
@section('breadcrumb', 'CRMKita › SPK')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div style="font-size:14px;color:#64748b;">Total <strong>{{ $spkList->total() }}</strong> SPK</div>
    <a href="{{ route('admin.spk.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat SPK
    </a>
</div>

<div class="card" style="margin-bottom:16px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div style="flex:1;min-width:180px;">
                <label class="form-label" style="margin-bottom:4px;">Cari SPK</label>
                <input type="text" name="search" class="form-input" placeholder="No. SPK, nama projek, klien..." value="{{ request('search') }}">
            </div>
            <div style="min-width:150px;">
                <label class="form-label" style="margin-bottom:4px;">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach(['draft'=>'Draft','sent'=>'Terkirim','signed'=>'Ditandatangani','active'=>'Aktif','completed'=>'Selesai','cancelled'=>'Batal'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request()->hasAny(['search','status']))<a href="{{ route('admin.spk.index') }}" class="btn btn-secondary">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nomor SPK</th>
                    <th>Klien</th>
                    <th>Nama Projek</th>
                    <th>Nilai</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spkList as $spk)
                @php $sColors=['draft'=>'gray','sent'=>'purple','signed'=>'blue','active'=>'green','completed'=>'green','cancelled'=>'red']; @endphp
                <tr>
                    <td>
                        <a href="{{ route('admin.spk.show', $spk) }}" style="font-weight:700;color:#3b82f6;text-decoration:none;font-size:13px;">{{ $spk->spk_number }}</a>
                    </td>
                    <td style="font-size:13px;font-weight:500;">{{ $spk->client_name }}</td>
                    <td style="font-size:13px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $spk->project_name }}</td>
                    <td style="font-size:13px;font-weight:700;">Rp {{ number_format($spk->project_value,0,',','.') }}</td>
                    <td style="font-size:13px;">{{ $spk->spk_date->format('d M Y') }}</td>
                    <td><span class="badge badge-{{ $sColors[$spk->status]??'gray' }}">{{ $spk->status_label }}</span></td>
                    <td style="text-align:right;">
                        <div style="display:flex;gap:6px;justify-content:flex-end;">
                            <a href="{{ route('admin.spk.show', $spk) }}" class="btn btn-ghost btn-xs">Detail</a>
                            <a href="{{ route('admin.spk.pdf', $spk) }}" class="btn btn-success btn-xs" target="_blank">PDF</a>
                            <a href="{{ route('admin.spk.edit', $spk) }}" class="btn btn-secondary btn-xs">Edit</a>
                            <form id="del-spk-{{ $spk->id }}" action="{{ route('admin.spk.destroy', $spk) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                            <button onclick="confirmDelete('del-spk-{{ $spk->id }}','{{ addslashes($spk->spk_number) }}')" class="btn btn-danger btn-xs">Hapus</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:48px;color:#94a3b8;">
                        <div style="font-size:36px;margin-bottom:10px;">📄</div>
                        <div style="font-size:15px;font-weight:600;color:#374151;margin-bottom:6px;">Belum ada SPK</div>
                        <a href="{{ route('admin.spk.create') }}" style="color:#3b82f6;font-size:14px;">Buat SPK pertama →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($spkList->hasPages())
<div style="margin-top:20px;display:flex;justify-content:center;">{{ $spkList->links() }}</div>
@endif
@endsection
