@extends('layouts.admin')
@section('title', 'Edit SPK')
@section('page-title', 'Edit SPK')
@section('breadcrumb', 'CRMKita › SPK › Edit')

@section('content')
<div style="max-width:860px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">✏️ Edit: {{ $spk->spk_number }}</div>
            <a href="{{ route('admin.spk.show', $spk) }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.spk.update', $spk) }}" method="POST">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Klien</label>
                        <select name="client_id" class="form-select">
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id',$spk->client_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Projek</label>
                        <select name="project_id" class="form-select">
                            <option value="">-- Tanpa Projek --</option>
                            @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ old('project_id',$spk->project_id)==$p->id?'selected':'' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal SPK <span class="required">*</span></label>
                        <input type="text" name="spk_date" class="form-input datepicker" autocomplete="off" value="{{ old('spk_date',$spk->spk_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach(['draft'=>'Draft','sent'=>'Terkirim','signed'=>'Ditandatangani','active'=>'Aktif','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status',$spk->status)==$v?'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="text" name="start_date" class="form-input datepicker" autocomplete="off" value="{{ old('start_date',$spk->start_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="text" name="end_date" class="form-input datepicker" autocomplete="off" value="{{ old('end_date',$spk->end_date?->format('Y-m-d')) }}">
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid #f1f5f9;margin:8px 0 20px;">
                <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">Data Klien</div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nama Klien <span class="required">*</span></label>
                        <input type="text" name="client_name" class="form-input" value="{{ old('client_name',$spk->client_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIK Klien</label>
                        <input type="text" name="client_nik" class="form-input" value="{{ old('client_nik',$spk->client_nik) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telepon Klien</label>
                        <input type="text" name="client_phone" class="form-input" value="{{ old('client_phone',$spk->client_phone) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">TTD Perusahaan</label>
                        <input type="text" name="signed_by_company" class="form-input" value="{{ old('signed_by_company',$spk->signed_by_company) }}">
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Alamat Klien</label>
                        <textarea name="client_address" class="form-textarea" rows="2">{{ old('client_address',$spk->client_address) }}</textarea>
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid #f1f5f9;margin:8px 0 20px;">
                <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">Detail Pekerjaan</div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Nama Pekerjaan <span class="required">*</span></label>
                        <input type="text" name="project_name" class="form-input" autocomplete="off" value="{{ old('project_name',$spk->project_name) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Jasa / Pekerjaan</label>
                        <input type="text" name="job_type" class="form-input" autocomplete="off" value="{{ old('job_type', $spk->job_type ?? 'Jasa Pembuatan Website') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estimasi Durasi (hari)</label>
                        <input type="number" name="duration_days" class="form-input" autocomplete="off" min="1" value="{{ old('duration_days', $spk->duration_days ?? 30) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nilai Pekerjaan (Rp) <span class="required">*</span></label>
                        <div class="rupiah-wrap">
                            <span class="rupiah-prefix">Rp</span>
                            <input type="text" class="form-input rupiah-input" data-target="project_value_raw"
                                   value="{{ number_format(old('project_value',$spk->project_value), 0, ',', '.') }}"
                                   placeholder="0" autocomplete="off">
                        </div>
                        <input type="hidden" name="project_value" id="project_value_raw" value="{{ old('project_value',$spk->project_value) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jumlah Revisi Minor</label>
                        <input type="number" name="revision_count" class="form-input" autocomplete="off" min="0" max="20" value="{{ old('revision_count', $spk->revision_count ?? 2) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Termin Pembayaran</label>
                        <input type="text" name="payment_terms" class="form-input" autocomplete="off" value="{{ old('payment_terms',$spk->payment_terms) }}">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Deskripsi Pekerjaan</label>
                        <textarea name="project_description" class="form-textarea ckeditor">{{ old('project_description',$spk->project_description) }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Output / Deliverable</label>
                        <textarea name="deliverables" class="form-textarea ckeditor">{{ old('deliverables',$spk->deliverables) }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Syarat & Ketentuan</label>
                        <textarea name="terms_conditions" class="form-textarea ckeditor">{{ old('terms_conditions',$spk->terms_conditions) }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.spk.show', $spk) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
// CKEditor handled globally via class="ckeditor"
</script>
@endpush
