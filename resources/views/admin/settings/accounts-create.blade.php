@extends('layouts.admin')
@section('title', 'Tambah Akun')
@section('page-title', 'Tambah Akun Admin')
@section('breadcrumb', 'CRMKita › Kelola Akun › Tambah')

@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">👤 Form Akun Baru</div>
            <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.accounts.store') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input {{ $errors->has('name')?'error':'' }}" value="{{ old('name') }}" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-input {{ $errors->has('email')?'error':'' }}" value="{{ old('email') }}" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <input type="password" name="password" class="form-input {{ $errors->has('password')?'error':'' }}" placeholder="Min. 8 karakter" required>
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="628xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role <span class="required">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
                            <option value="superadmin" {{ old('role')=='superadmin'?'selected':'' }}>Superadmin</option>
                        </select>
                    </div>
                </div>
                <div style="background:#fef9c3;border:1px solid #fef08a;border-radius:10px;padding:12px 16px;font-size:13px;color:#854d0e;margin-bottom:16px;">
                    ⚠️ <strong>Superadmin</strong> dapat mengakses semua fitur termasuk kelola akun pengguna.
                </div>
                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
