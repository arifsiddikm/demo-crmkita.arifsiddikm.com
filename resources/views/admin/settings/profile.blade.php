@extends('layouts.admin')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('breadcrumb', 'CRMKita › Profil')

@section('content')
<div style="max-width:720px;">
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><div class="card-title">👤 Data Profil</div></div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;">
                    <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                         style="width:88px;height:88px;border-radius:16px;object-fit:cover;border:3px solid #e2e8f0;">
                    <div>
                        <div style="font-size:18px;font-weight:800;color:#0f172a;">{{ $user->name }}</div>
                        <div style="font-size:13px;color:#64748b;margin-bottom:10px;">{{ ucfirst($user->role) }} · {{ $user->email }}</div>
                        <input type="file" id="avatar" name="avatar" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                        <button type="button" onclick="document.getElementById('avatar').click()" class="btn btn-secondary btn-sm">Ganti Foto</button>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input {{ $errors->has('name')?'error':'' }}" value="{{ old('name',$user->name) }}" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-input {{ $errors->has('email')?'error':'' }}" value="{{ old('email',$user->email) }}" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-input" value="{{ old('phone',$user->phone) }}" placeholder="628xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-input" value="{{ ucfirst($user->role) }}" disabled style="background:#f8fafc;color:#64748b;">
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Bio / Deskripsi</label>
                        <textarea name="bio" class="form-textarea" rows="3" placeholder="Ceritakan tentang diri Anda...">{{ old('bio',$user->bio) }}</textarea>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><div class="card-title">🔐 Ganti Password</div></div>
        <div class="card-body">
            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Password Saat Ini <span class="required">*</span></label>
                        <input type="password" name="current_password" class="form-input {{ $errors->has('current_password')?'error':'' }}" placeholder="Password lama" required>
                        @error('current_password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password Baru <span class="required">*</span></label>
                        <input type="password" name="password" class="form-input {{ $errors->has('password')?'error':'' }}" placeholder="Minimal 8 karakter" required>
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru" required>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <button type="submit" class="btn btn-warning">Ganti Password</button>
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
