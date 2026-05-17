{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- SPK PDF — CRMKita                                                  --}}
{{-- Surat Perintah Kerja dengan 8 PASAL                                --}}
{{-- Pasal 1-4: dinamis dari form                                       --}}
{{-- Pasal 5-8: hard-coded (Hak/Kepemilikan, Kerahasiaan, Perselisihan, Penutup) --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
@php
    use App\Helpers\Terbilang;

    // Hitung DP & pelunasan dari payment_terms (default 50/50)
    $dpPercent       = 50;
    $pelunasanPercent= 50;
    $dpAmount        = $spk->project_value * $dpPercent / 100;
    $pelunasanAmount = $spk->project_value * $pelunasanPercent / 100;

    // Format tanggal Indonesia
    $spkDate    = \Carbon\Carbon::parse($spk->spk_date);
    $signDate   = $spk->company_signed_date ? \Carbon\Carbon::parse($spk->company_signed_date) : $spkDate;

    // Status display
    $statusLabels = [
        'draft'=>'DRAFT', 'sent'=>'TERKIRIM', 'signed'=>'DITANDATANGANI',
        'active'=>'AKTIF', 'completed'=>'SELESAI', 'cancelled'=>'DIBATALKAN',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SPK {{ $spk->spk_number }}</title>
<style>
    /* DomPDF margin — pendekatan TERBUKTI work:
       @page margin: 0 + wrapper <div class="page-wrapper"> dengan padding */
    @page {
        size: A4 portrait;
        margin: 0;
    }
    * { box-sizing: border-box; }
    html, body {
        margin: 0;
        padding: 0;
        width: 100%;
    }
    body {
        font-family: 'Helvetica', Arial, sans-serif;
        color: #1e293b;
        font-size: 10.5px;
        line-height: 1.55;
    }
    .page-wrapper {
        /* SPK panjang 8 pasal — sedikit hemat dari invoice */
        padding: 15mm 13mm 13mm 13mm;
    }

    /* HEADER */
    .header {
        border-bottom: 3px solid #1e3a5f;
        padding-bottom: 12px;
        margin-bottom: 14px;
    }
    .header-top { display: table; width: 100%; }
    .header-left { display: table-cell; vertical-align: middle; width: 100%; text-align: center; }
    .company-name {
        font-size: 22px;
        font-weight: bold;
        color: #1e3a5f;
        letter-spacing: -0.5px;
    }
    .company-tagline {
        font-size: 10px;
        color: #64748b;
        margin-top: 2px;
    }
    .company-meta {
        font-size: 9px;
        color: #475569;
        margin-top: 5px;
    }

    /* TITLE */
    .doc-title {
        text-align: center;
        margin: 14px 0 4px;
    }
    .doc-title h1 {
        font-size: 16px;
        font-weight: bold;
        color: #1e3a5f;
        letter-spacing: 1px;
    }
    .doc-title .subtitle {
        font-size: 13px;
        font-weight: bold;
        color: #3b82f6;
        margin-top: 2px;
        text-transform: uppercase;
    }
    .doc-title .number {
        font-size: 11px;
        color: #475569;
        margin-top: 4px;
    }

    /* PARTIES */
    .parties {
        margin-top: 16px;
    }
    .party-intro {
        font-size: 10.5px;
        margin-bottom: 6px;
    }
    .party-label {
        font-size: 11px;
        font-weight: bold;
        color: #1e3a5f;
        margin: 8px 0 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .party-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 4px;
    }
    .party-table td {
        padding: 3px 0;
        font-size: 10.5px;
        vertical-align: top;
    }
    .party-table td.k {
        font-weight: bold;
        width: 130px;
        color: #1e3a5f;
    }
    .party-table td.s { width: 10px; }
    .party-italic {
        font-size: 9.5px;
        font-style: italic;
        color: #64748b;
        margin-top: 3px;
        text-align: center;
    }
    .both-parties {
        font-weight: bold;
        text-align: center;
        margin: 10px 0 14px;
        font-size: 11px;
        color: #1e3a5f;
    }

    /* PASAL */
    .pasal {
        margin-top: 12px;
        page-break-inside: avoid;
    }
    .pasal-title {
        font-size: 11.5px;
        font-weight: bold;
        color: #1e3a5f;
        background: #eff6ff;
        padding: 6px 10px;
        border-left: 4px solid #3b82f6;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .pasal ul {
        list-style: none;
        padding-left: 14px;
    }
    .pasal ul li {
        font-size: 10.5px;
        margin-bottom: 4px;
        position: relative;
        padding-left: 12px;
    }
    .pasal ul li::before {
        content: "•";
        position: absolute;
        left: 0;
        color: #3b82f6;
        font-weight: bold;
    }
    .pasal ul ul {
        margin-top: 3px;
        padding-left: 14px;
    }
    .pasal ul ul li::before {
        content: "◦";
    }
    .pasal p {
        font-size: 10.5px;
        margin-bottom: 4px;
        padding-left: 14px;
    }

    /* PAYMENT TABLE */
    .payment-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5px;
        margin: 6px 0 4px 14px;
        width: calc(100% - 14px);
    }
    .payment-table th {
        background: #f1f5f9;
        color: #475569;
        padding: 5px 8px;
        text-align: left;
        font-size: 8.5px;
        font-weight: bold;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: 1px solid #e2e8f0;
    }
    .payment-table td {
        padding: 4px 8px;
        border: 1px solid #e2e8f0;
        font-size: 9.5px;
    }
    .payment-table td.bank-name { font-weight: bold; color: #0f172a; }
    .payment-table td.acct      { font-family: 'Courier New', monospace; color: #1e3a5f; font-weight: bold; }

    /* SIGNATURE */
    .signature-section {
        margin-top: 18px;
        page-break-inside: avoid;
    }
    .sign-place {
        text-align: right;
        font-size: 10.5px;
        margin-bottom: 10px;
    }
    .sig-table {
        width: 100%;
        border-collapse: collapse;
    }
    .sig-table td {
        width: 50%;
        vertical-align: top;
        padding: 0 12px;
        text-align: center;
    }
    .sig-header {
        font-weight: bold;
        font-size: 11px;
        color: #1e3a5f;
        margin-bottom: 4px;
    }
    .sig-subheader {
        font-size: 10px;
        color: #475569;
        margin-bottom: 38px;
    }
    .sig-image {
        max-height: 50px;
        margin-bottom: -38px;
    }
    .sig-name {
        font-weight: bold;
        font-size: 10.5px;
        text-decoration: underline;
        color: #0f172a;
        padding-top: 2px;
        margin-top: 4px;
    }
    .sig-role {
        font-size: 9.5px;
        color: #64748b;
    }

    /* FOOTER */
    .footer {
        margin-top: 14px;
        padding-top: 6px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        font-size: 8.5px;
        color: #94a3b8;
    }
    .footer-brand { color: #1e3a5f; font-weight: bold; }
</style>
</head>
<body>
<div class="page-wrapper">

{{-- HEADER --}}
<div class="header">
    <div class="header-top">
        <div class="header-left">
            <div class="company-name">{{ $company->company_name ?? 'CRMKita' }}</div>
            <div class="company-tagline">{{ $company->company_description ?? 'Sistem Manajemen Klien Profesional' }}</div>
            <div class="company-meta">
                @if($company->company_email) {{ $company->company_email }} @endif
                @if($company->company_phone) | {{ $company->company_phone }} @endif
                @if($company->company_website) | {{ $company->company_website }} @endif
                @if($company->company_address) | {{ $company->company_address }} @endif
                @if($company->company_npwp) | NPWP: {{ $company->company_npwp }} @endif
            </div>
        </div>
    </div>
</div>

{{-- TITLE --}}
<div class="doc-title">
    <h1>SURAT PERINTAH KERJA</h1>
    <div class="subtitle">{{ strtoupper($spk->job_type ?? 'Jasa Pembuatan Website') }}</div>
    <div class="number">No: {{ $spk->spk_number }}</div>
</div>

{{-- PARTIES --}}
<div class="parties">
    <div class="party-intro">Yang bertanda tangan di bawah ini:</div>

    <div class="party-label">PIHAK PERTAMA (KLIEN)</div>
    <table class="party-table">
        <tr><td class="k">Nama</td><td class="s">:</td><td>{{ $spk->client_name }}</td></tr>
        @if($spk->client && $spk->client->company_name)
            <tr><td class="k">Instansi/Perusahaan</td><td class="s">:</td><td>{{ $spk->client->company_name }}</td></tr>
        @endif
        @if($spk->client && $spk->client->company_position)
            <tr><td class="k">Jabatan</td><td class="s">:</td><td>{{ $spk->client->company_position }}</td></tr>
        @endif
        @if($spk->client_address)
            <tr><td class="k">Alamat</td><td class="s">:</td><td>{{ $spk->client_address }}</td></tr>
        @endif
        @if($spk->client_phone)
            <tr><td class="k">No. Telepon</td><td class="s">:</td><td>{{ $spk->client_phone }}</td></tr>
        @endif
        @if($spk->client_nik)
            <tr><td class="k">NIK</td><td class="s">:</td><td>{{ $spk->client_nik }}</td></tr>
        @endif
    </table>
    <div class="party-italic">(selanjutnya disebut PIHAK PERTAMA / KLIEN)</div>

    <div class="party-label">PIHAK KEDUA (PENYEDIA JASA)</div>
    <table class="party-table">
        <tr><td class="k">Nama</td><td class="s">:</td><td>{{ $company->company_name ?? 'CRMKita' }}</td></tr>
        @if($company->company_description)
            <tr><td class="k">Bidang Usaha</td><td class="s">:</td><td>{{ $company->company_description }}</td></tr>
        @endif
        @if($company->company_npwp)
            <tr><td class="k">NPWP</td><td class="s">:</td><td>{{ $company->company_npwp }}</td></tr>
        @endif
        @if($company->company_address)
            <tr><td class="k">Alamat</td><td class="s">:</td><td>{{ $company->company_address }}</td></tr>
        @endif
        @if($company->company_phone)
            <tr><td class="k">No. Telepon</td><td class="s">:</td><td>{{ $company->company_phone }}</td></tr>
        @endif
        @if($company->company_email)
            <tr><td class="k">Email</td><td class="s">:</td><td>{{ $company->company_email }}</td></tr>
        @endif
        @if($company->company_website)
            <tr><td class="k">Website</td><td class="s">:</td><td>{{ $company->company_website }}</td></tr>
        @endif
    </table>
    <div class="party-italic">(selanjutnya disebut PIHAK KEDUA / PENYEDIA JASA)</div>

    <div class="both-parties">PIHAK PERTAMA dan PIHAK KEDUA selanjutnya disebut PARA PIHAK.</div>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 1 — RUANG LINGKUP PEKERJAAN (DINAMIS)                       --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 1 – RUANG LINGKUP PEKERJAAN</div>
    <ul>
        <li>PIHAK KEDUA akan memberikan {{ strtolower($spk->job_type ?? 'jasa pembuatan website') }} kepada PIHAK PERTAMA sesuai kebutuhan dan kesepakatan awal (brief), meliputi desain tampilan, pengembangan sistem, dan pengujian.</li>

        @if($spk->project_description)
            <li>{!! strip_tags($spk->project_description, '<br><b><strong><i><em>') !!}</li>
        @else
            <li>Pekerjaan yang dikembangkan adalah <strong>{{ $spk->project_name }}</strong> untuk {{ $spk->client_name }}{{ $spk->client && $spk->client->company_name ? ' (' . $spk->client->company_name . ')' : '' }}.</li>
        @endif

        @if($spk->deliverables)
            <li>Fitur / output yang termasuk dalam ruang lingkup pekerjaan:
                <div style="padding-left:8px; margin-top:3px;">
                    {!! $spk->deliverables !!}
                </div>
            </li>
        @endif

        <li>Hal-hal di luar ruang lingkup di atas yang diminta oleh PIHAK PERTAMA akan dikenakan biaya tambahan yang disepakati bersama secara tertulis.</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 2 — JANGKA WAKTU PENGERJAAN (DINAMIS)                       --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 2 – JANGKA WAKTU PENGERJAAN</div>
    <ul>
        <li>Estimasi pekerjaan dilaksanakan selama <strong>{{ $spk->duration_days ?? 30 }} ({{ ucwords(Terbilang::make($spk->duration_days ?? 30)) }}) hari kerja</strong>, terhitung sejak pembayaran uang muka (DP) diterima dan data pendukung/brief dinyatakan lengkap.</li>

        @if($spk->start_date && $spk->end_date)
            <li>Periode pengerjaan: <strong>{{ \Carbon\Carbon::parse($spk->start_date)->translatedFormat('d F Y') }}</strong> sampai dengan <strong>{{ \Carbon\Carbon::parse($spk->end_date)->translatedFormat('d F Y') }}</strong>.</li>
        @endif

        <li>Jika terdapat keterlambatan dari PIHAK PERTAMA dalam penyediaan data/materi/feedback, maka jadwal pengerjaan dapat mundur sesuai durasi keterlambatan tersebut.</li>

        <li>Perpanjangan waktu pengerjaan wajib disepakati bersama secara tertulis.</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 3 — BIAYA & PEMBAYARAN (DINAMIS)                            --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 3 – BIAYA &amp; PEMBAYARAN</div>
    <ul>
        <li>Total nilai pekerjaan sebesar <strong>Rp {{ number_format($spk->project_value, 0, ',', '.') }} ({{ ucwords(Terbilang::rupiah($spk->project_value)) }})</strong>.</li>

        <li>Pembayaran dilakukan dengan skema termin sebagai berikut:
            <ul>
                <li>DP / Termin 1 ({{ $dpPercent }}%): <strong>Rp {{ number_format($dpAmount, 0, ',', '.') }}</strong> dibayarkan saat penandatanganan SPK.</li>
                <li>Pelunasan / Termin 2 ({{ $pelunasanPercent }}%): <strong>Rp {{ number_format($pelunasanAmount, 0, ',', '.') }}</strong> dibayarkan setelah pekerjaan selesai dan ditampilkan kepada PIHAK PERTAMA untuk peninjauan.</li>
            </ul>
        </li>

        @if($spk->payment_terms)
            <li>Ketentuan pembayaran tambahan: {{ $spk->payment_terms }}</li>
        @endif

        <li>Biaya pihak ketiga seperti domain, hosting, dan layanan tambahan lainnya (jika ada) menjadi tanggungan PIHAK PERTAMA.</li>

        @if($paymentMethods->count() > 0)
            <li>Pembayaran via transfer ke salah satu rekening resmi PIHAK KEDUA berikut:
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th style="width:30%;">Nama Bank / E-Wallet</th>
                            <th style="width:35%;">Nomor Rekening</th>
                            <th>Atas Nama</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paymentMethods as $pm)
                            <tr>
                                <td class="bank-name">{{ $pm->bank_name }}</td>
                                <td class="acct">{{ $pm->account_number }}</td>
                                <td>{{ $pm->account_holder }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </li>
        @endif
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 4 — REVISI & KETENTUAN PERUBAHAN (SEMI-DINAMIS)             --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 4 – REVISI &amp; KETENTUAN PERUBAHAN</div>
    <ul>
        <li>Paket pekerjaan ini mencakup revisi minor sebanyak maksimal <strong>{{ $spk->revision_count ?? 2 }} ({{ ucwords(Terbilang::make($spk->revision_count ?? 2)) }}) kali</strong> selama masa pengerjaan, tanpa biaya tambahan, sepanjang revisi tidak mengubah ruang lingkup yang telah disepakati.</li>

        <li>Revisi diklasifikasikan sebagai berikut:
            <ul>
                <li><strong>Revisi Minor:</strong> Perubahan teks, warna, layout ringan, atau penyesuaian konten kecil tanpa mengubah fungsi atau struktur sistem.</li>
                <li><strong>Revisi Major:</strong> Penambahan fitur baru, perubahan alur/logika sistem, perombakan desain menyeluruh, atau permintaan di luar ruang lingkup yang disepakati.</li>
            </ul>
        </li>

        <li>Revisi di luar ketentuan di atas (revisi major atau melebihi batas revisi minor) akan dikenakan biaya tambahan yang akan diinformasikan kepada PIHAK PERTAMA sebelum pengerjaan dimulai.</li>

        <li>Pengerjaan revisi tambahan baru akan dilaksanakan setelah adanya persetujuan biaya tambahan dari PIHAK PERTAMA secara tertulis (melalui aplikasi pesan/email/dokumen).</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 5 — HAK & KEPEMILIKAN (HARD-CODED)                          --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 5 – HAK &amp; KEPEMILIKAN</div>
    <ul>
        <li>Hak kepemilikan penuh atas hasil pekerjaan (source code, desain, dan database) sepenuhnya menjadi milik PIHAK PERTAMA setelah seluruh kewajiban pembayaran dinyatakan lunas.</li>
        <li>Sebelum pelunasan dilakukan, PIHAK KEDUA berhak menahan akses source code dan tidak melakukan deployment final.</li>
        <li>PIHAK KEDUA berhak menggunakan proyek ini sebagai portofolio kerja, kecuali PIHAK PERTAMA menyatakan keberatan secara tertulis.</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 6 — KERAHASIAAN (HARD-CODED)                                --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 6 – KERAHASIAAN</div>
    <ul>
        <li>PARA PIHAK sepakat untuk menjaga kerahasiaan data, informasi, dan dokumen yang diperoleh selama kerja sama berlangsung.</li>
        <li>Kewajiban kerahasiaan ini berlaku selama dan setelah berakhirnya perjanjian.</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 7 — PENYELESAIAN PERSELISIHAN (HARD-CODED)                  --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 7 – PENYELESAIAN PERSELISIHAN</div>
    <ul>
        <li>Segala perselisihan yang timbul dari perjanjian ini akan diselesaikan secara musyawarah untuk mufakat terlebih dahulu.</li>
        <li>Apabila musyawarah tidak mencapai kesepakatan, para pihak dapat menempuh jalur penyelesaian sesuai ketentuan hukum yang berlaku di Indonesia.</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- PASAL 8 — PENUTUP (HARD-CODED)                                    --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="pasal">
    <div class="pasal-title">PASAL 8 – PENUTUP</div>
    <ul>
        <li>Hal-hal yang belum diatur dalam perjanjian ini akan disepakati bersama secara musyawarah dan dituangkan dalam addendum yang merupakan bagian tak terpisahkan dari SPK ini.</li>
        <li>Perjanjian ini dibuat dengan sadar, tanpa paksaan, dan tekanan dari pihak mana pun.</li>
        <li>Perjanjian ini ditandatangani secara elektronik dan/atau dengan e-Meterai resmi yang memiliki kekuatan hukum yang sama dengan dokumen bermeterai fisik sesuai UU No. 11 Tahun 2008 tentang Informasi dan Transaksi Elektronik.</li>
        <li>Perjanjian ini dibuat dalam rangkap 2 (dua) eksemplar, masing-masing memiliki kekuatan hukum yang sama: satu untuk PIHAK PERTAMA dan satu untuk PIHAK KEDUA.</li>
    </ul>
</div>

{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- TANDA TANGAN (rapat — supaya muat 1 halaman tambahan saja)        --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
<div class="signature-section">
    <div class="sign-place">
        {{ explode(',', $company->company_address ?? 'Jakarta')[0] ?? 'Jakarta' }}, {{ $signDate->translatedFormat('d F Y') }}
    </div>

    <table class="sig-table">
        <tr>
            <td>
                <div class="sig-header">PIHAK PERTAMA</div>
                <div class="sig-subheader">{{ $spk->client_name }}</div>
                <div class="sig-name">( {{ $spk->client_name }} )</div>
                <div class="sig-role">
                    @if($spk->client && $spk->client->company_position)
                        {{ $spk->client->company_position }}
                    @else
                        Klien
                    @endif
                </div>
            </td>
            <td>
                <div class="sig-header">PIHAK KEDUA</div>
                <div class="sig-subheader">{{ $company->company_name ?? 'CRMKita' }}</div>
                @if($spk->company_signature && file_exists(public_path('storage/' . $spk->company_signature)))
                    <img src="{{ public_path('storage/' . $spk->company_signature) }}" alt="TTD" class="sig-image">
                @endif
                <div class="sig-name">( {{ $spk->signed_by_company ?? $company->company_name ?? 'CRMKita' }} )</div>
                <div class="sig-role">
                    {{ $company->company_name ?? 'CRMKita' }}
                    @if($company->company_npwp) <br><span style="font-size:9px;">NPWP: {{ $company->company_npwp }}</span> @endif
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- FOOTER --}}
<div class="footer">
    <span class="footer-brand">{{ $company->company_name ?? 'CRMKita' }}</span>
    @if($company->company_website) | {{ $company->company_website }} @endif
    @if($company->company_email) | {{ $company->company_email }} @endif
    @if($company->company_phone) | {{ $company->company_phone }} @endif
</div>

</div> {{-- /.page-wrapper --}}
</body>
</html>
