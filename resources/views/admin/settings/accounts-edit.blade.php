@extends('layouts.admin')
@section('title', 'Edit Akun')
@section('page-title', 'Edit Akun')
@section('breadcrumb', 'CRMKita › Kelola Akun › Edit')

@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">✏️ Edit: {{ $account->name }}</div>
            <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.accounts.update', $account) }}" method="POST">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input {{ $errors->has('name')?'error':'' }}" value="{{ old('name',$account->name) }}" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-input {{ $errors->has('email')?'error':'' }}" value="{{ old('email',$account->email) }}" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password Baru <span style="color:#94a3b8;font-weight:400;">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" class="form-input {{ $errors->has('password')?'error':'' }}" placeholder="Min. 8 karakter">
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-input" value="{{ old('phone',$account->phone) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role <span class="required">*</span></label>
                        <select name="role" class="form-select" required {{ $account->id===auth()->id()?'disabled':'' }}>
                            <option value="admin" {{ old('role',$account->role)=='admin'?'selected':'' }}>Admin</option>
                            <option value="superadmin" {{ old('role',$account->role)=='superadmin'?'selected':'' }}>Superadmin</option>
                        </select>
                        @if($account->id===auth()->id())
                        <input type="hidden" name="role" value="{{ $account->role }}">
                        <div class="form-hint">Tidak bisa mengubah role akun sendiri.</div>
                        @endif
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Status Akun</label>
                        <div style="display:flex;gap:20px;">
                            <label class="form-check">
                                <input type="radio" name="is_active" value="1" class="form-radio-input" {{ old('is_active',$account->is_active?'1':'0')=='1'?'checked':'' }} {{ $account->id===auth()->id()?'disabled':'' }}>
                                <span class="form-check-label">✅ Aktif</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="is_active" value="0" class="form-radio-input" {{ old('is_active',$account->is_active?'1':'0')=='0'?'checked':'' }} {{ $account->id===auth()->id()?'disabled':'' }}>
                                <span class="form-check-label">❌ Nonaktif</span>
                            </label>
                        </div>
                        @if($account->id===auth()->id())
                        <input type="hidden" name="is_active" value="1">
                        <div class="form-hint">Tidak bisa menonaktifkan akun sendiri.</div>
                        @endif
                    </div>
                </div>
                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
