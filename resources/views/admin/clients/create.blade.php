@extends('layouts.admin')
@section('title', 'Tambah Klien')
@section('page-title', 'Tambah Klien Baru')
@section('breadcrumb', 'CRMKita › Data Klien › Tambah')

@section('content')
<div style="max-width:760px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">📋 Form Data Klien</div>
            <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Foto / Avatar Klien</label>
                        <div style="display:flex;align-items:center;gap:16px;">
                            <img id="avatarPreview" src="https://ui-avatars.com/api/?name=Klien&background=1e3a5f&color=fff&size=80"
                                 style="width:72px;height:72px;border-radius:12px;object-fit:cover;border:2px solid #e2e8f0;">
                            <div>
                                <input type="file" id="avatar" name="avatar" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                                <button type="button" onclick="document.getElementById('avatar').click()" class="btn btn-secondary btn-sm">Upload Foto</button>
                                <div class="form-hint">JPG, PNG. Maks 2MB</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="name" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}"
                               value="{{ old('name') }}" placeholder="Budi Santoso" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="nik">NIK (KTP)</label>
                        <input type="text" id="nik" name="nik" class="form-input {{ $errors->has('nik') ? 'error' : '' }}"
                               value="{{ old('nik') }}" placeholder="3271xxxxxxxxxxxx" maxlength="20">
                        @error('nik') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                               value="{{ old('email') }}" placeholder="budi@example.com">
                        @error('email') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" class="form-input {{ $errors->has('phone') ? 'error' : '' }}"
                               value="{{ old('phone') }}" placeholder="628xxxxxxxxxx">
                        @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="company_name">Nama Perusahaan</label>
                        <input type="text" id="company_name" name="company_name" class="form-input"
                               value="{{ old('company_name') }}" placeholder="PT. Maju Bersama">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="company_position">Jabatan di Perusahaan</label>
                        <input type="text" id="company_position" name="company_position" class="form-input"
                               value="{{ old('company_position') }}" placeholder="Direktur, Manager, dll">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="city">Kota</label>
                        <input type="text" id="city" name="city" class="form-input"
                               value="{{ old('city') }}" placeholder="Bandung">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="npwp">NPWP</label>
                        <input type="text" id="npwp" name="npwp" class="form-input"
                               value="{{ old('npwp') }}" placeholder="00.000.000.0-000.000">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label" for="address">Alamat Lengkap</label>
                        <textarea id="address" name="address" class="form-textarea" rows="3"
                                  placeholder="Jl. Contoh No. 123, Kel. Contoh, Kec. Contoh">{{ old('address') }}</textarea>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Status Klien <span class="required">*</span></label>
                        <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:4px;">
                            @foreach(['active' => 'Aktif', 'prospect' => 'Prospek', 'inactive' => 'Nonaktif'] as $val => $label)
                            <label class="form-check">
                                <input type="radio" name="status" value="{{ $val }}" class="form-radio-input"
                                       {{ old('status', 'active') == $val ? 'checked' : '' }}>
                                <span class="form-check-label">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('status') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label" for="notes">Catatan Tambahan</label>
                        <textarea id="notes" name="notes" class="form-textarea" rows="3"
                                  placeholder="Informasi tambahan tentang klien...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Klien
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
