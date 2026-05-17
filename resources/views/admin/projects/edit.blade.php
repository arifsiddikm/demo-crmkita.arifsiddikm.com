@extends('layouts.admin')
@section('title', 'Edit Projek')
@section('page-title', 'Edit Projek')
@section('breadcrumb', 'CRMKita › Projek › Edit')

@section('content')
<div style="max-width:820px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">✏️ Edit: {{ $project->name }}</div>
            <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Nama Projek <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input" value="{{ old('name',$project->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Klien <span class="required">*</span></label>
                        <select name="client_id" class="form-select" required>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id',$project->client_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach(['pending'=>'Menunggu','in_progress'=>'Berjalan','revision'=>'Revisi','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $val=>$label)
                            <option value="{{ $val }}" {{ old('status',$project->status)==$val?'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nilai Projek (Rp) <span class="required">*</span></label>
                        <input type="number" name="value" class="form-input" value="{{ old('value',$project->value) }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">DP (Rp)</label>
                        <input type="number" name="dp_amount" class="form-input" value="{{ old('dp_amount',$project->dp_amount) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="text" name="start_date" class="form-input datepicker" autocomplete="off" value="{{ old('start_date',$project->start_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="text" name="deadline" class="form-input datepicker" autocomplete="off" value="{{ old('deadline',$project->deadline?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="text" name="completed_date" class="form-input datepicker" autocomplete="off" value="{{ old('completed_date',$project->completed_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Progress (%)</label>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <input type="range" name="progress" id="progressRange" min="0" max="100" value="{{ old('progress',$project->progress) }}"
                                   style="flex:1;accent-color:var(--accent);" oninput="document.getElementById('progressVal').textContent=this.value+'%'">
                            <span id="progressVal" style="font-weight:700;min-width:40px;">{{ old('progress',$project->progress) }}%</span>
                        </div>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-textarea ckeditor">{{ old('description',$project->description) }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Lingkup Pekerjaan</label>
                        <textarea name="scope_of_work" class="form-textarea ckeditor">{{ old('scope_of_work',$project->scope_of_work) }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Catatan Internal</label>
                        <textarea name="notes" class="form-textarea" rows="3">{{ old('notes',$project->notes) }}</textarea>
                    </div>
                </div>
                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>


</script>
@endpush
