@extends('layouts.admin')
@section('title', 'Buat SPK')
@section('page-title', 'Buat SPK Baru')
@section('breadcrumb', 'CRMKita › SPK › Buat')

@section('content')
<div style="max-width:860px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">📄 Form Surat Perintah Kerja</div>
            <a href="{{ route('admin.spk.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.spk.store') }}" method="POST" id="spkForm">
                @csrf

                {{-- Header Info --}}
                <div style="background:#f0f9ff;border-radius:12px;padding:16px 20px;margin-bottom:20px;font-size:13px;color:#0369a1;border:1px solid #bae6fd;">
                    💡 Pilih klien terlebih dahulu untuk otomatis mengisi data klien pada SPK.
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Klien <span class="required">*</span></label>
                        <select name="client_id" id="clientSelect" class="form-select" required onchange="autoFillClient(this)">
                            <option value="">-- Pilih Klien --</option>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}"
                                    data-name="{{ $c->name }}"
                                    data-nik="{{ $c->nik }}"
                                    data-phone="{{ $c->phone }}"
                                    data-address="{{ $c->address }}"
                                    {{ old('client_id', request('client_id'))==$c->id?'selected':'' }}>
                                {{ $c->name }}{{ $c->company_name ? ' - '.$c->company_name : '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Projek (Opsional)</label>
                        <select name="project_id" id="projectSelect" class="form-select" onchange="autoFillProject(this)">
                            <option value="">-- Pilih Projek --</option>
                            @foreach($projects as $p)
                            <option value="{{ $p->id }}"
                                    data-name="{{ $p->name }}"
                                    data-value="{{ $p->value }}"
                                    data-start="{{ $p->start_date?->format('Y-m-d') }}"
                                    data-end="{{ $p->deadline?->format('Y-m-d') }}"
                                    {{ old('project_id', request('project_id'))==$p->id?'selected':'' }}>
                                {{ $p->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal SPK <span class="required">*</span></label>
                        <input type="text" name="spk_date" class="form-input datepicker" autocomplete="off" value="{{ old('spk_date', now()->format('Y-m-d')) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach(['draft'=>'Draft','sent'=>'Terkirim','signed'=>'Ditandatangani','active'=>'Aktif','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status','draft')==$v?'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai Pekerjaan</label>
                        <input type="text" name="start_date" id="startDate" class="form-input datepicker" autocomplete="off" value="{{ old('start_date') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Selesai Pekerjaan</label>
                        <input type="text" name="end_date" id="endDate" class="form-input datepicker" autocomplete="off" value="{{ old('end_date') }}">
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid #f1f5f9;margin:8px 0 20px;">
                <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">📋 Data Klien / Pemberi Kerja</div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Nama Klien <span class="required">*</span></label>
                        <input type="text" name="client_name" id="clientName" class="form-input {{ $errors->has('client_name')?'error':'' }}"
                               value="{{ old('client_name') }}" placeholder="Nama klien di SPK" required>
                        @error('client_name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">NIK / KTP Klien</label>
                        <input type="text" name="client_nik" id="clientNik" class="form-input" value="{{ old('client_nik') }}" placeholder="3271xxxxxxxxxxxx">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Telepon Klien</label>
                        <input type="text" name="client_phone" id="clientPhone" class="form-input" value="{{ old('client_phone') }}" placeholder="628xxxxxxxxxx">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ditandatangani oleh (Pihak Perusahaan)</label>
                        <input type="text" name="signed_by_company" class="form-input" value="{{ old('signed_by_company', $company->company_name) }}" placeholder="{{ $company->company_name }}">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Alamat Klien</label>
                        <textarea name="client_address" id="clientAddress" class="form-textarea" rows="2">{{ old('client_address') }}</textarea>
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid #f1f5f9;margin:8px 0 20px;">
                <div style="font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">📁 Detail Pekerjaan</div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Nama Pekerjaan / Projek <span class="required">*</span></label>
                        <input type="text" name="project_name" id="projectName" class="form-input {{ $errors->has('project_name')?'error':'' }}"
                               value="{{ old('project_name') }}" placeholder="Website Company Profile PT. XYZ" required>
                        @error('project_name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Jasa / Pekerjaan</label>
                        <input type="text" name="job_type" class="form-input" autocomplete="off" value="{{ old('job_type', 'Jasa Pembuatan Website') }}" placeholder="Jasa Pembuatan Website">
                        <div style="font-size:11px; color:#94a3b8; margin-top:3px;">Tampil di subjudul SPK PDF (mis: "JASA PEMBUATAN WEBSITE")</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estimasi Durasi (hari kerja)</label>
                        <input type="number" name="duration_days" class="form-input" autocomplete="off" min="1" value="{{ old('duration_days', 30) }}" placeholder="30">
                        <div style="font-size:11px; color:#94a3b8; margin-top:3px;">Untuk PASAL 2 — jangka waktu pengerjaan</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nilai Pekerjaan (Rp) <span class="required">*</span></label>
                        <div class="rupiah-wrap">
                            <span class="rupiah-prefix">Rp</span>
                            <input type="text" class="form-input rupiah-input" data-target="project_value_raw"
                                   value="{{ old('project_value') ? number_format(old('project_value'),0,',','.') : '' }}"
                                   placeholder="0" autocomplete="off">
                        </div>
                        <input type="hidden" name="project_value" id="project_value_raw" value="{{ old('project_value', 0) }}" required>
                        @error('project_value')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jumlah Revisi Minor (gratis)</label>
                        <input type="number" name="revision_count" class="form-input" autocomplete="off" min="0" max="10" value="{{ old('revision_count', 2) }}" placeholder="2">
                        <div style="font-size:11px; color:#94a3b8; margin-top:3px;">Untuk PASAL 4 — batas revisi tanpa biaya tambahan</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Termin Pembayaran</label>
                        <input type="text" name="payment_terms" class="form-input" autocomplete="off" value="{{ old('payment_terms', '50% DP saat tanda tangan SPK, 50% saat selesai') }}" placeholder="50% DP, 50% setelah selesai">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Deskripsi / Detail Pekerjaan</label>
                        <textarea name="project_description" class="form-textarea ckeditor">{{ old('project_description') }}</textarea>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Output / Deliverable</label>
                        <textarea name="deliverables" class="form-textarea ckeditor">{{ old('deliverables') }}</textarea>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Syarat & Ketentuan</label>
                        <textarea name="terms_conditions" class="form-textarea ckeditor">{{ old('terms_conditions') }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.spk.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan SPK
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// CKEditor handled globally via class="ckeditor"

function autoFillClient(select) {
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return;
    document.getElementById('clientName').value  = opt.dataset.name    || '';
    document.getElementById('clientNik').value   = opt.dataset.nik     || '';
    document.getElementById('clientPhone').value = opt.dataset.phone   || '';
    document.getElementById('clientAddress').value = opt.dataset.address || '';
}

function autoFillProject(select) {
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return;
    document.getElementById('projectName').value  = opt.dataset.name  || '';
    document.getElementById('projectValue').value = opt.dataset.value || '';
    if (opt.dataset.start) document.getElementById('startDate')._flatpickr?.setDate(opt.dataset.start);
    if (opt.dataset.end)   document.getElementById('endDate')._flatpickr?.setDate(opt.dataset.end);
}

// Auto fill on page load if query params
window.addEventListener('DOMContentLoaded', () => {
    const clientSel = document.getElementById('clientSelect');
    if (clientSel.value) autoFillClient(clientSel);
    const projSel = document.getElementById('projectSelect');
    if (projSel.value) autoFillProject(projSel);
});
</script>
@endpush
