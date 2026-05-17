@extends('layouts.admin')
@section('title', 'Edit Metode Pembayaran')
@section('page-title', 'Edit Metode Pembayaran')
@section('breadcrumb', 'CRMKita › Metode Pembayaran › Edit')

@section('content')
<form action="{{ route('admin.payment-methods.update', $method) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
    @csrf @method('PUT')
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">
        <div class="card">
            <div class="card-header">
                <div class="card-title">💳 Detail Metode Pembayaran</div>
            </div>
            <div class="card-body" style="padding:24px;">
                <div class="form-group">
                    <label class="form-label">Tipe <span style="color:#ef4444;">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="bank" {{ old('type', $method->type) == 'bank' ? 'selected' : '' }}>🏦 Bank</option>
                        <option value="ewallet" {{ old('type', $method->type) == 'ewallet' ? 'selected' : '' }}>📱 E-Wallet</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Bank / E-Wallet <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="bank_name" class="form-input" autocomplete="off" value="{{ old('bank_name', $method->bank_name) }}" required>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nomor Rekening / HP <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="account_number" class="form-input" autocomplete="off" value="{{ old('account_number', $method->account_number) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Atas Nama <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="account_holder" class="form-input" autocomplete="off" value="{{ old('account_holder', $method->account_holder) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="notes" class="form-input" rows="3" autocomplete="off">{{ old('notes', $method->notes) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Logo (opsional)</label>
                    @if($method->logo_url)
                        <div style="margin-bottom:12px; display:flex; align-items:center; gap:12px;">
                            <img src="{{ $method->logo_url }}" alt="Logo" style="width:60px; height:60px; object-fit:contain; border:1px solid #e2e8f0; border-radius:8px;">
                            <span style="font-size:13px; color:#64748b;">Logo saat ini. Upload baru untuk mengganti.</span>
                        </div>
                    @endif
                    <input type="file" name="logo" class="form-input" accept="image/png,image/jpeg,image/jpg,image/svg+xml">
                    <div style="font-size:12px; color:#94a3b8; margin-top:4px;">Format: JPG/PNG/SVG, maks 1MB.</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">⚙️ Pengaturan</div>
            </div>
            <div class="card-body" style="padding:24px;">
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" autocomplete="off" min="0" value="{{ old('sort_order', $method->sort_order) }}">
                </div>

                <div class="form-group">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $method->is_active) ? 'checked' : '' }} style="width:18px; height:18px; accent-color:var(--accent);">
                        <span style="font-weight:600;">Aktifkan</span>
                    </label>
                </div>

                <div style="margin-top:24px; padding-top:20px; border-top:1px solid #e2e8f0;">
                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-bottom:8px;">
                        💾 Simpan Perubahan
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
