@extends('layouts.admin')
@section('title', 'Tambah Metode Pembayaran')
@section('page-title', 'Tambah Metode Pembayaran')
@section('breadcrumb', 'CRMKita › Metode Pembayaran › Tambah')

@section('content')
<form action="{{ route('admin.payment-methods.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
    @csrf
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">
        {{-- Form utama --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">💳 Detail Metode Pembayaran</div>
            </div>
            <div class="card-body" style="padding:24px;">
                <div class="form-group">
                    <label class="form-label">Tipe <span style="color:#ef4444;">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="bank" {{ old('type') == 'bank' ? 'selected' : '' }}>🏦 Bank</option>
                        <option value="ewallet" {{ old('type') == 'ewallet' ? 'selected' : '' }}>📱 E-Wallet</option>
                    </select>
                    @error('type') <div style="color:#ef4444; font-size:13px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Bank / E-Wallet <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="bank_name" class="form-input" autocomplete="off" placeholder="Contoh: Bank Mandiri, OVO, Dana" value="{{ old('bank_name') }}" required>
                    @error('bank_name') <div style="color:#ef4444; font-size:13px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nomor Rekening / HP <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="account_number" class="form-input" autocomplete="off" placeholder="Contoh: 1234567890123" value="{{ old('account_number') }}" required>
                        @error('account_number') <div style="color:#ef4444; font-size:13px; margin-top:4px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Atas Nama <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="account_holder" class="form-input" autocomplete="off" placeholder="Nama pemilik rekening" value="{{ old('account_holder') }}" required>
                        @error('account_holder') <div style="color:#ef4444; font-size:13px; margin-top:4px;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="notes" class="form-input" rows="3" autocomplete="off" placeholder="Misal: hanya untuk transfer di atas Rp 1.000.000">{{ old('notes') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Logo (opsional)</label>
                    <input type="file" name="logo" class="form-input" accept="image/png,image/jpeg,image/jpg,image/svg+xml">
                    <div style="font-size:12px; color:#94a3b8; margin-top:4px;">Format: JPG/PNG/SVG, maks 1MB. Akan tampil di invoice & SPK.</div>
                </div>
            </div>
        </div>

        {{-- Sidebar setting --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">⚙️ Pengaturan</div>
            </div>
            <div class="card-body" style="padding:24px;">
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" autocomplete="off" min="0" placeholder="Otomatis di akhir" value="{{ old('sort_order') }}">
                    <div style="font-size:12px; color:#94a3b8; margin-top:4px;">Angka kecil tampil duluan. Kosongkan untuk auto.</div>
                </div>

                <div class="form-group">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width:18px; height:18px; accent-color:var(--accent);">
                        <span style="font-weight:600;">Aktifkan</span>
                    </label>
                    <div style="font-size:12px; color:#94a3b8; margin-top:4px; padding-left:28px;">Hanya metode aktif yang tampil di invoice & SPK.</div>
                </div>

                <div style="margin-top:24px; padding-top:20px; border-top:1px solid #e2e8f0;">
                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-bottom:8px;">
                        💾 Simpan Metode
                    </button>
                    <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary" style="width:100%; justify-content:center;">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
