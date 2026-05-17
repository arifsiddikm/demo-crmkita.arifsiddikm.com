@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('breadcrumb', 'CRMKita › Pengaturan')

@section('content')
<div style="max-width:800px;">
    {{-- Company Settings --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><div class="card-title">🏢 Profil Perusahaan / Instansi</div></div>
        <div class="card-body">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Logo Perusahaan</label>
                        <div style="display:flex;align-items:center;gap:16px;">
                            <img id="logoPreview" src="{{ $company->logo_url }}" alt="Logo"
                                 style="width:72px;height:72px;border-radius:12px;object-fit:contain;border:2px solid #e2e8f0;background:#f8fafc;padding:4px;">
                            <div>
                                <input type="file" id="logoFile" name="company_logo" accept="image/*" style="display:none" onchange="previewLogo(this)">
                                <button type="button" onclick="document.getElementById('logoFile').click()" class="btn btn-secondary btn-sm">Upload Logo</button>
                                <div class="form-hint">JPG, PNG, SVG. Maks 2MB</div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Perusahaan <span class="required">*</span></label>
                        <input type="text" name="company_name" class="form-input" value="{{ old('company_name', $company->company_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Perusahaan</label>
                        <input type="email" name="company_email" class="form-input" value="{{ old('company_email', $company->company_email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telepon / WhatsApp</label>
                        <input type="text" name="company_phone" class="form-input" value="{{ old('company_phone', $company->company_phone) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Website</label>
                        <input type="url" name="company_website" class="form-input" value="{{ old('company_website', $company->company_website) }}" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="company_npwp" class="form-input" value="{{ old('company_npwp', $company->company_npwp) }}">
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Alamat</label>
                        <textarea name="company_address" class="form-textarea" rows="3">{{ old('company_address', $company->company_address) }}</textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Deskripsi Perusahaan</label>
                        <textarea name="company_description" id="companyDesc" class="form-textarea">{{ old('company_description', $company->company_description) }}</textarea>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:8px;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <button type="submit" class="btn btn-primary">Simpan Profil Perusahaan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Signature --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><div class="card-title">✍️ Tanda Tangan Perusahaan</div></div>
        <div class="card-body">
            <div style="display:flex;align-items:center;gap:20px;margin-bottom:16px;">
                @if($company->signature_image)
                <img src="{{ $company->signature_url }}" alt="TTD" style="height:60px;object-fit:contain;border:1px solid #e2e8f0;border-radius:8px;padding:6px;background:#f8fafc;">
                <span style="font-size:13px;color:#64748b;">Tanda tangan saat ini</span>
                @else
                <div style="width:140px;height:60px;border:2px dashed #d1d5db;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;color:#94a3b8;">Belum ada TTD</div>
                @endif
            </div>
            <form action="{{ route('admin.settings.signature') }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:12px;align-items:flex-end;">
                @csrf @method('PUT')
                <div class="form-group" style="flex:1;margin-bottom:0;">
                    <label class="form-label">Upload Gambar Tanda Tangan</label>
                    <input type="file" name="signature_image" class="form-input" accept="image/*" required style="padding:8px;">
                    <div class="form-hint">Format PNG transparan recommended. Maks 2MB</div>
                </div>
                <button type="submit" class="btn btn-primary">Upload TTD</button>
            </form>
        </div>
    </div>

    {{-- Theme Customization --}}
    <div class="card">
        <div class="card-header"><div class="card-title">🎨 Kustomisasi Tema (Per Akun)</div></div>
        <div class="card-body">
            <div style="background:#f0f9ff;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#0369a1;border:1px solid #bae6fd;">
                💡 Perubahan tema hanya berlaku untuk akun Anda dan tidak mempengaruhi tampilan klien.
            </div>
            <form action="{{ route('admin.settings.theme') }}" method="POST">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px;">
                    <div class="form-group">
                        <label class="form-label">Warna Utama</label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="color" name="primary_color" value="{{ old('primary_color', $preference->primary_color ?? '#1e3a5f') }}"
                                   style="width:44px;height:36px;border:1.5px solid #d1d5db;border-radius:8px;cursor:pointer;padding:2px;">
                            <input type="text" id="primaryHex" value="{{ $preference->primary_color ?? '#1e3a5f' }}"
                                   class="form-input" style="flex:1;" oninput="syncColor('primary_color', this.value)">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warna Aksen</label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="color" name="accent_color" value="{{ old('accent_color', $preference->accent_color ?? '#3b82f6') }}"
                                   style="width:44px;height:36px;border:1.5px solid #d1d5db;border-radius:8px;cursor:pointer;padding:2px;">
                            <input type="text" id="accentHex" value="{{ $preference->accent_color ?? '#3b82f6' }}"
                                   class="form-input" style="flex:1;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warna Sidebar</label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="color" name="sidebar_color" value="{{ old('sidebar_color', $preference->sidebar_color ?? '#0f2744') }}"
                                   style="width:44px;height:36px;border:1.5px solid #d1d5db;border-radius:8px;cursor:pointer;padding:2px;">
                            <input type="text" id="sidebarHex" value="{{ $preference->sidebar_color ?? '#0f2744' }}"
                                   class="form-input" style="flex:1;">
                        </div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                    <div class="form-group">
                        <label class="form-label">Mode Tampilan</label>
                        <div style="display:flex;gap:16px;flex-wrap:wrap;">
                            @foreach(['light'=>'☀️ Light','dark'=>'🌙 Dark'] as $val=>$label)
                            <label class="form-check">
                                <input type="radio" name="theme_mode" value="{{ $val }}" class="form-radio-input" {{ ($preference->theme_mode??'light')==$val?'checked':'' }}>
                                <span class="form-check-label">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ukuran Font</label>
                        <div style="display:flex;gap:16px;flex-wrap:wrap;">
                            @foreach(['sm'=>'Kecil','md'=>'Normal','lg'=>'Besar'] as $val=>$label)
                            <label class="form-check">
                                <input type="radio" name="font_size" value="{{ $val }}" class="form-radio-input" {{ ($preference->font_size??'md')==$val?'checked':'' }}>
                                <span class="form-check-label">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Preset Colors --}}
                <div class="form-group">
                    <label class="form-label">Preset Tema Cepat</label>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px;">
                        @foreach([
                            ['name'=>'Navy (Default)','primary'=>'#1e3a5f','accent'=>'#3b82f6','sidebar'=>'#0f2744'],
                            ['name'=>'Forest','primary'=>'#14532d','accent'=>'#22c55e','sidebar'=>'#052e16'],
                            ['name'=>'Slate','primary'=>'#1e293b','accent'=>'#64748b','sidebar'=>'#0f172a'],
                            ['name'=>'Violet','primary'=>'#4c1d95','accent'=>'#8b5cf6','sidebar'=>'#2e1065'],
                            ['name'=>'Rose','primary'=>'#881337','accent'=>'#f43f5e','sidebar'=>'#4c0519'],
                        ] as $preset)
                        <button type="button" onclick="applyPreset('{{ $preset['primary'] }}','{{ $preset['accent'] }}','{{ $preset['sidebar'] }}')"
                                style="background:{{ $preset['sidebar'] }};color:#fff;border:none;border-radius:8px;padding:8px 14px;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;border:2px solid transparent;transition:border-color 0.2s;"
                                onmouseover="this.style.borderColor='#fff'" onmouseout="this.style.borderColor='transparent'">
                            {{ $preset['name'] }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <button type="submit" class="btn btn-primary">Simpan Tema</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClassicEditor.create(document.querySelector('#companyDesc')).catch(console.error);

function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('logoPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

function applyPreset(primary, accent, sidebar) {
    document.querySelector('[name="primary_color"]').value = primary;
    document.querySelector('[name="accent_color"]').value = accent;
    document.querySelector('[name="sidebar_color"]').value = sidebar;
    document.getElementById('primaryHex').value = primary;
    document.getElementById('accentHex').value = accent;
    document.getElementById('sidebarHex').value = sidebar;
}
</script>
@endpush
