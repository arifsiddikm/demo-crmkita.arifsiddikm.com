@extends('layouts.admin')
@section('title', 'Data Klien')
@section('page-title', 'Data Klien')
@section('breadcrumb', 'CRMKita › Data Klien')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <div style="font-size:14px;color:#64748b;">Total <strong>{{ $clients->total() }}</strong> klien terdaftar</div>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Klien
    </a>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
            <div style="flex:1; min-width:200px;">
                <label class="form-label" style="margin-bottom:4px;">Cari Klien</label>
                <input type="text" name="search" class="form-input" placeholder="Nama, email, telepon..." value="{{ request('search') }}">
            </div>
            <div style="min-width:150px;">
                <label class="form-label" style="margin-bottom:4px;">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status')=='active'?'selected':'' }}>Aktif</option>
                    <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Nonaktif</option>
                    <option value="prospect" {{ request('status')=='prospect'?'selected':'' }}>Prospek</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

{{-- Client Grid --}}
<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:16px;">
    @forelse($clients as $client)
    <div class="card" style="transition:transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
        <div class="card-body">
            <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:14px;">
                <img src="{{ $client->avatar_url }}" alt="{{ $client->name }}"
                     style="width:48px;height:48px;border-radius:12px;object-fit:cover;flex-shrink:0;">
                <div style="flex:1;overflow:hidden;">
                    <div style="font-size:15px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $client->name }}
                    </div>
                    @if($client->company_name)
                    <div style="font-size:12px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $client->company_name }}</div>
                    @endif
                    @php $statusColors = ['active'=>'green','inactive'=>'gray','prospect'=>'blue'] @endphp
                    <span class="badge badge-{{ $statusColors[$client->status] ?? 'gray' }}" style="margin-top:4px;">
                        {{ ucfirst($client->status === 'active' ? 'Aktif' : ($client->status === 'inactive' ? 'Nonaktif' : 'Prospek')) }}
                    </span>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px;">
                @if($client->phone)
                <div style="font-size:13px;color:#64748b;display:flex;gap:6px;align-items:center;">
                    📞 <span>{{ $client->phone }}</span>
                </div>
                @endif
                @if($client->email)
                <div style="font-size:13px;color:#64748b;display:flex;gap:6px;align-items:center;overflow:hidden;">
                    ✉️ <span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $client->email }}</span>
                </div>
                @endif
                @if($client->city)
                <div style="font-size:13px;color:#64748b;display:flex;gap:6px;align-items:center;">
                    📍 <span>{{ $client->city }}</span>
                </div>
                @endif
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:16px;">
                <div style="background:#f8fafc;border-radius:8px;padding:8px 12px;text-align:center;">
                    <div style="font-size:18px;font-weight:800;color:#0f172a;">{{ $client->projects_count }}</div>
                    <div style="font-size:11px;color:#64748b;font-weight:500;">Projek</div>
                </div>
                <div style="background:#f8fafc;border-radius:8px;padding:8px 12px;text-align:center;">
                    <div style="font-size:18px;font-weight:800;color:#0f172a;">{{ $client->invoices_count }}</div>
                    <div style="font-size:11px;color:#64748b;font-weight:500;">Invoice</div>
                </div>
            </div>

            <div style="display:flex;gap:8px;">
                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Detail</a>
                <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-ghost btn-sm btn-icon" title="Edit">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </a>
                <form id="del-client-{{ $client->id }}" action="{{ route('admin.clients.destroy', $client) }}" method="POST" style="display:none;">
                    @csrf @method('DELETE')
                </form>
                <button type="button" onclick="confirmDelete('del-client-{{ $client->id }}','{{ addslashes($client->name) }}')"
                        class="btn btn-danger btn-sm btn-icon" title="Hapus">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1; text-align:center; padding:60px 20px;">
        <div style="font-size:48px;margin-bottom:12px;">👥</div>
        <div style="font-size:16px;font-weight:600;color:#374151;margin-bottom:6px;">Belum ada klien</div>
        <div style="font-size:14px;color:#94a3b8;margin-bottom:16px;">Mulai dengan menambahkan klien pertama Anda</div>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">+ Tambah Klien Pertama</a>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($clients->hasPages())
<div style="margin-top:24px; display:flex; justify-content:center;">
    {{ $clients->links() }}
</div>
@endif
@endsection
