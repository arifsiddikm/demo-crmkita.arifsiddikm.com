@extends('layouts.admin')
@section('title', 'Metode Pembayaran')
@section('page-title', 'Metode Pembayaran')
@section('breadcrumb', 'CRMKita › Metode Pembayaran')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <div style="font-size:14px;color:#64748b;">Total <strong>{{ $methods->total() }}</strong> metode pembayaran. Daftar ini akan ditampilkan di Invoice & SPK.</div>
    </div>
    <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-primary">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Metode
    </a>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
            <div style="flex:1; min-width:200px;">
                <label class="form-label" style="margin-bottom:4px;">Cari</label>
                <input type="text" name="search" class="form-input" autocomplete="off" placeholder="Nama bank, nomor rekening, atas nama..." value="{{ request('search') }}">
            </div>
            <div style="min-width:160px;">
                <label class="form-label" style="margin-bottom:4px;">Tipe</label>
                <select name="type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="bank" {{ request('type')=='bank'?'selected':'' }}>Bank</option>
                    <option value="ewallet" {{ request('type')=='ewallet'?'selected':'' }}>E-Wallet</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search') || request('type'))
                <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body" style="padding:0;">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="padding:14px 16px; text-align:left; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Urutan</th>
                        <th style="padding:14px 16px; text-align:left; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Tipe</th>
                        <th style="padding:14px 16px; text-align:left; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Nama Bank / E-Wallet</th>
                        <th style="padding:14px 16px; text-align:left; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Nomor</th>
                        <th style="padding:14px 16px; text-align:left; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Atas Nama</th>
                        <th style="padding:14px 16px; text-align:center; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                        <th style="padding:14px 16px; text-align:right; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($methods as $method)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:14px 16px; color:#64748b; font-weight:600;">#{{ $method->sort_order }}</td>
                        <td style="padding:14px 16px;">
                            <span class="badge badge-{{ $method->type === 'bank' ? 'blue' : 'purple' }}">
                                {{ $method->type_label }}
                            </span>
                        </td>
                        <td style="padding:14px 16px;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                @if($method->logo_url)
                                    <img src="{{ $method->logo_url }}" alt="{{ $method->bank_name }}" style="width:32px; height:32px; object-fit:contain; border-radius:6px; border:1px solid #e2e8f0;">
                                @else
                                    <div style="width:32px; height:32px; background:#f1f5f9; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#64748b; font-weight:700; font-size:12px;">
                                        {{ strtoupper(substr($method->bank_name, 0, 2)) }}
                                    </div>
                                @endif
                                <div style="font-weight:600; color:#0f172a;">{{ $method->bank_name }}</div>
                            </div>
                        </td>
                        <td style="padding:14px 16px;">
                            <code style="background:#f1f5f9; padding:4px 10px; border-radius:6px; font-size:13px; color:#0f172a; font-family:'DM Mono',monospace;">{{ $method->account_number }}</code>
                        </td>
                        <td style="padding:14px 16px; color:#374151;">{{ $method->account_holder }}</td>
                        <td style="padding:14px 16px; text-align:center;">
                            <form action="{{ route('admin.payment-methods.toggle', $method) }}" method="POST" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="badge badge-{{ $method->is_active ? 'green' : 'gray' }}" style="cursor:pointer; border:none;" title="Klik untuk toggle status">
                                    {{ $method->is_active ? '● Aktif' : '○ Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td style="padding:14px 16px; text-align:right;">
                            <a href="{{ route('admin.payment-methods.edit', $method) }}" class="btn btn-sm btn-secondary" style="margin-right:6px;">Edit</a>
                            <form action="{{ route('admin.payment-methods.destroy', $method) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus metode pembayaran ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding:60px 20px; text-align:center; color:#94a3b8;">
                            <div style="font-size:48px; margin-bottom:12px;">💳</div>
                            <div style="font-weight:600; color:#475569;">Belum ada metode pembayaran</div>
                            <div style="font-size:13px; margin-top:4px;">Tambahkan metode pembayaran untuk ditampilkan di invoice & SPK.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($methods->hasPages())
    <div style="margin-top:20px;">
        {{ $methods->links() }}
    </div>
@endif
@endsection
