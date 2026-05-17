@extends('layouts.admin')
@section('title', 'Edit Klien')
@section('page-title', 'Edit Data Klien')
@section('breadcrumb', 'CRMKita › Data Klien › Edit')

@section('content')
<div style="max-width:760px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">✏️ Edit: {{ $client->name }}</div>
            <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.clients.update', $client) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Foto / Avatar Klien</label>
                        <div style="display:flex;align-items:center;gap:16px;">
                            <img id="avatarPreview" src="{{ $client->avatar_url }}"
                                 style="width:72px;height:72px;border-radius:12px;object-fit:cover;border:2px solid #e2e8f0;">
                            <div>
                                <input type="file" id="avatar" name="avatar" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                                <button type="button" onclick="document.getElementById('avatar').click()" class="btn btn-secondary btn-sm">Ganti Foto</button>
                                <div class="form-hint">JPG, PNG. Maks 2MB. Kosongkan jika tidak ingin mengubah.</div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" value="{{ old('name', $client->name) }}" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIK (KTP)</label>
                        <input type="text" name="nik" class="form-input" value="{{ old('nik', $client->nik) }}" maxlength="20">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" value="{{ old('email', $client->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-input" value="{{ old('phone', $client->phone) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-input" value="{{ old('company_name', $client->company_name) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="company_position" class="form-input" value="{{ old('company_position', $client->company_position) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kota</label>
                        <input type="text" name="city" class="form-input" value="{{ old('city', $client->city) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-input" value="{{ old('npwp', $client->npwp) }}">
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="address" class="form-textarea" rows="3">{{ old('address', $client->address) }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Status Klien <span class="required">*</span></label>
                        <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:4px;">
                            @foreach(['active' => 'Aktif', 'prospect' => 'Prospek', 'inactive' => 'Nonaktif'] as $val => $label)
                            <label class="form-check">
                                <input type="radio" name="status" value="{{ $val }}" class="form-radio-input" {{ old('status', $client->status) == $val ? 'checked' : '' }}>
                                <span class="form-check-label">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="notes" class="form-textarea" rows="3">{{ old('notes', $client->notes) }}</textarea>
                    </div>
                </div>
                <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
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
