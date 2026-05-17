@extends('layouts.admin')
@section('title', 'Kelola Akun')
@section('page-title', 'Kelola Akun Admin')
@section('breadcrumb', 'CRMKita › Kelola Akun')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div style="font-size:14px;color:#64748b;">Total <strong>{{ $accounts->total() }}</strong> akun terdaftar</div>
    <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Akun
    </a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $acc)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <img src="{{ $acc->avatar_url }}" alt="{{ $acc->name }}" style="width:36px;height:36px;border-radius:8px;object-fit:cover;">
                            <div>
                                <div style="font-size:14px;font-weight:700;color:#0f172a;">{{ $acc->name }}</div>
                                @if($acc->id === auth()->id())<span style="font-size:10px;background:#dbeafe;color:#1d4ed8;padding:2px 7px;border-radius:10px;font-weight:700;">Anda</span>@endif
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $acc->email }}</td>
                    <td style="font-size:13px;">{{ $acc->phone ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $acc->role==='superadmin'?'badge-purple':'badge-blue' }}">{{ ucfirst($acc->role) }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $acc->is_active?'badge-active':'badge-inactive' }}">{{ $acc->is_active?'Aktif':'Nonaktif' }}</span>
                    </td>
                    <td style="font-size:13px;color:#64748b;">{{ $acc->created_at->format('d M Y') }}</td>
                    <td style="text-align:right;">
                        <div style="display:flex;gap:6px;justify-content:flex-end;">
                            <a href="{{ route('admin.accounts.edit', $acc) }}" class="btn btn-secondary btn-xs">Edit</a>
                            @if($acc->id !== auth()->id())
                            <form id="del-acc-{{ $acc->id }}" action="{{ route('admin.accounts.destroy', $acc) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                            <button onclick="confirmDelete('del-acc-{{ $acc->id }}','{{ addslashes($acc->name) }}')" class="btn btn-danger btn-xs">Hapus</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:#94a3b8;">Belum ada akun</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($accounts->hasPages())<div style="margin-top:20px;display:flex;justify-content:center;">{{ $accounts->links() }}</div>@endif
@endsection
