@extends('layouts.admin')
@section('title', 'Tambah Projek')
@section('page-title', 'Tambah Projek Baru')
@section('breadcrumb', 'CRMKita › Data Projek › Tambah')

@section('content')
<div style="max-width:820px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">📁 Form Data Projek</div>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.projects.store') }}" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Nama Projek <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input {{ $errors->has('name')?'error':'' }}"
                               value="{{ old('name') }}" placeholder="Website Company Profile PT. XYZ" required>
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Klien <span class="required">*</span></label>
                        <select name="client_id" class="form-select {{ $errors->has('client_id')?'error':'' }}" required>
                            <option value="">-- Pilih Klien --</option>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ (old('client_id', request('client_id'))==$c->id)?'selected':'' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status Projek <span class="required">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach(['pending'=>'Menunggu','in_progress'=>'Berjalan','revision'=>'Revisi','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $val=>$label)
                            <option value="{{ $val }}" {{ old('status','pending')==$val?'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nilai Projek (Rp) <span class="required">*</span></label>
                        <div class="rupiah-wrap">
                            <span class="rupiah-prefix">Rp</span>
                            <input type="text" class="form-input rupiah-input" data-target="value_raw"
                                   value="{{ old('value') ? number_format(old('value'),0,',','.') : '' }}"
                                   placeholder="0" autocomplete="off">
                        </div>
                        <input type="hidden" name="value" id="value_raw" value="{{ old('value', 0) }}" required>
                        @error('value')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">DP / Uang Muka (Rp)</label>
                        <div class="rupiah-wrap">
                            <span class="rupiah-prefix">Rp</span>
                            <input type="text" class="form-input rupiah-input" data-target="dp_raw"
                                   value="{{ old('dp_amount') ? number_format(old('dp_amount'),0,',','.') : '' }}"
                                   placeholder="0" autocomplete="off">
                        </div>
                        <input type="hidden" name="dp_amount" id="dp_raw" value="{{ old('dp_amount', 0) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="text" name="start_date" class="form-input datepicker" autocomplete="off" value="{{ old('start_date') }}" placeholder="YYYY-MM-DD">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="text" name="deadline" class="form-input datepicker" autocomplete="off" value="{{ old('deadline') }}" placeholder="YYYY-MM-DD">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Progress (%)</label>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <input type="range" name="progress" id="progressRange" min="0" max="100" value="{{ old('progress',0) }}"
                                   style="flex:1;accent-color:var(--accent);" oninput="document.getElementById('progressVal').textContent=this.value+'%'">
                            <span id="progressVal" style="font-weight:700;color:#0f172a;min-width:40px;">{{ old('progress',0) }}%</span>
                        </div>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Deskripsi Projek</label>
                        <textarea name="description" class="form-textarea ckeditor">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Lingkup Pekerjaan (Scope of Work)</label>
                        <textarea name="scope_of_work" class="form-textarea ckeditor">{{ old('scope_of_work') }}</textarea>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Catatan Internal</label>
                        <textarea name="notes" class="form-textarea" rows="3" placeholder="Catatan internal tentang projek ini...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Projek
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
// CKEditor init handled globally via class="ckeditor"
</script>
@endpush
