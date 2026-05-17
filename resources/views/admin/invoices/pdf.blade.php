{{-- ════════════════════════════════════════════════════════════════ --}}
{{-- INVOICE PDF — CRMKita                                              --}}
{{-- 2 Mode: DP (sebagian) / PELUNASAN (sisa setelah DP) / FULL (langsung lunas) --}}
{{-- Kompak: 3 item masih muat 1 halaman A4                             --}}
{{-- ════════════════════════════════════════════════════════════════ --}}
@php
    use App\Helpers\Terbilang;

    // Tentukan mode invoice
    $isDp        = $invoice->dp_paid > 0 && $invoice->status !== 'paid' && in_array($invoice->status, ['dp_paid','partial']);
    $isPelunasan = $invoice->status === 'paid' && $invoice->dp_paid > 0 && $invoice->dp_paid < $invoice->total;
    $isFull      = !$isDp && !$isPelunasan; // draft/sent/paid full/cancelled/overdue tanpa DP

    // Label & nominal yang ditagih
    if ($isPelunasan) {
        $label       = 'PELUNASAN';
        $amountToPay = $invoice->total - $invoice->dp_paid;
    } elseif ($isDp) {
        $label       = 'DOWN PAYMENT (DP)';
        $amountToPay = $invoice->dp_paid;
    } else {
        $label       = 'INVOICE';
        $amountToPay = $invoice->total;
    }

    // Status display
    $statusLabels = [
        'draft'=>'DRAFT', 'sent'=>'TERKIRIM', 'dp_paid'=>'DOWN PAYMENT',
        'partial'=>'BAYAR SEBAGIAN', 'paid'=>'LUNAS', 'overdue'=>'JATUH TEMPO', 'cancelled'=>'DIBATALKAN',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice {{ $invoice->invoice_number }}</title>
<style>
    /* ════════════════════════════════════════════════════════
       DomPDF MARGIN — PENDEKATAN TERBUKTI WORK
       ──────────────────────────────────────────────────────────
       DomPDF (semua versi termasuk 3.x) sering ABAIKAN @page margin
       — apapun unit yang dipakai (px/mm/cm/pt). Solusi yang reliable:

       1. Set @page margin: 0 (paksa DomPDF mulai dari tepi kertas)
       2. Wrapper <div class="page-wrapper"> dengan PADDING jadi
          sumber margin satu-satunya
       3. Padding wrapper = 15mm/13mm = standar dokumen profesional
       ════════════════════════════════════════════════════════ */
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
        font-size: 11px;
        line-height: 1.5;
    }
    .page-wrapper {
        /* INI YANG NGASIH MARGIN. Top right bottom left.
           Atas sedikit lebih besar untuk ruang header. */
        padding: 18mm 14mm 14mm 14mm;
    }

    /* HEADER */
    .header {
        border-bottom: 3px solid #1e3a5f;
        padding-bottom: 14px;
        margin-bottom: 18px;
    }
    .header-top {
        display: table;
        width: 100%;
    }
    .header-left {
        display: table-cell;
        vertical-align: middle;
        width: 60%;
    }
    .header-right {
        display: table-cell;
        vertical-align: middle;
        width: 40%;
        text-align: right;
    }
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
        font-size: 9.5px;
        color: #475569;
        margin-top: 6px;
    }
    .invoice-badge {
        display: inline-block;
        padding: 8px 18px;
        background: #1e3a5f;
        color: #fff;
        font-weight: bold;
        font-size: 16px;
        letter-spacing: 1px;
        border-radius: 6px;
    }
    .invoice-sublabel {
        font-size: 10px;
        font-weight: bold;
        color: #3b82f6;
        margin-top: 6px;
        letter-spacing: 1px;
    }

    /* TAGIHAN & DETAIL BOX */
    .info-grid {
        display: table;
        width: 100%;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
    }
    .info-cell {
        display: table-cell;
        width: 50%;
        padding: 12px 14px;
        vertical-align: top;
    }
    .info-cell:first-child {
        border-right: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .info-label {
        font-size: 9px;
        font-weight: bold;
        color: #64748b;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 11px;
        color: #0f172a;
        font-weight: 600;
    }
    .info-row {
        display: table;
        width: 100%;
        margin-bottom: 4px;
    }
    .info-row .k {
        display: table-cell;
        width: 110px;
        font-size: 10px;
        color: #64748b;
    }
    .info-row .v {
        display: table-cell;
        font-size: 10.5px;
        color: #0f172a;
        font-weight: 600;
    }
    .status-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: bold;
        letter-spacing: 0.5px;
        background: #dbeafe;
        color: #1e40af;
    }
    .status-pill.paid    { background: #dcfce7; color: #166534; }
    .status-pill.overdue { background: #fee2e2; color: #991b1b; }
    .status-pill.draft   { background: #f1f5f9; color: #475569; }

    /* TABEL ITEM */
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .items-table thead th {
        background: #1e3a5f;
        color: #fff;
        font-size: 10px;
        font-weight: bold;
        text-align: left;
        padding: 9px 10px;
        letter-spacing: 0.5px;
    }
    .items-table thead th.center { text-align: center; }
    .items-table thead th.right  { text-align: right; }
    .items-table tbody td {
        border-bottom: 1px solid #e2e8f0;
        padding: 9px 10px;
        font-size: 10.5px;
        vertical-align: top;
    }
    .items-table tbody td.center { text-align: center; }
    .items-table tbody td.right  { text-align: right; }
    .item-desc-bold {
        font-weight: bold;
        color: #0f172a;
        margin-bottom: 1px;
    }

    /* TOTALS */
    .totals-wrap {
        display: table;
        width: 100%;
        margin-bottom: 12px;
    }
    .totals-spacer {
        display: table-cell;
        width: 50%;
    }
    .totals-box {
        display: table-cell;
        width: 50%;
        vertical-align: top;
    }
    .totals-table {
        width: 100%;
        border-collapse: collapse;
    }
    .totals-table td {
        padding: 5px 10px;
        font-size: 10.5px;
    }
    .totals-table td.label {
        text-align: right;
        color: #64748b;
    }
    .totals-table td.value {
        text-align: right;
        font-weight: 600;
        color: #0f172a;
        width: 130px;
    }
    .totals-table tr.grand td {
        background: #1e3a5f;
        color: #fff;
        font-size: 12px;
        font-weight: bold;
        padding: 9px 12px;
    }
    .totals-table tr.grand td.label { color: #fff; }

    /* TERBILANG */
    .terbilang {
        font-size: 10px;
        font-style: italic;
        color: #475569;
        padding: 8px 12px;
        background: #f8fafc;
        border-left: 3px solid #3b82f6;
        margin-bottom: 14px;
    }

    /* PAYMENT METHODS */
    .payment-section {
        margin-bottom: 12px;
    }
    .section-title {
        font-size: 11px;
        font-weight: bold;
        color: #1e3a5f;
        margin-bottom: 6px;
        padding-bottom: 4px;
        border-bottom: 2px solid #3b82f6;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .payment-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5px;
    }
    .payment-table th {
        background: #f1f5f9;
        color: #64748b;
        padding: 6px 9px;
        text-align: left;
        font-size: 8.5px;
        font-weight: bold;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: 1px solid #e2e8f0;
    }
    .payment-table td {
        padding: 5px 9px;
        border: 1px solid #e2e8f0;
        font-size: 9.5px;
    }
    .payment-table td.bank-name {
        font-weight: bold;
        color: #0f172a;
        width: 35%;
    }
    .payment-table td.account-no {
        font-family: 'Courier New', monospace;
        color: #1e3a5f;
        font-weight: bold;
        width: 30%;
    }

    /* NOTES */
    .notes-box {
        font-size: 9.5px;
        color: #475569;
        padding: 8px 12px;
        background: #fffbeb;
        border-left: 3px solid #f59e0b;
        margin-bottom: 10px;
        line-height: 1.6;
    }

    /* FOOTER */
    .footer {
        margin-top: 14px;
        padding-top: 8px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        font-size: 9px;
        color: #94a3b8;
    }
    .footer-brand {
        color: #1e3a5f;
        font-weight: bold;
    }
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
                @if($company->company_address)
                    <br>{{ $company->company_address }}
                @endif
                @if($company->company_npwp)
                    <br>NPWP: {{ $company->company_npwp }}
                @endif
            </div>
        </div>
        <div class="header-right">
            <div class="invoice-badge">INVOICE</div>
            <div class="invoice-sublabel">{{ $label }}</div>
        </div>
    </div>
</div>

{{-- TAGIHAN KEPADA & DETAIL --}}
<div class="info-grid">
    <div class="info-cell">
        <div class="info-label">Tagihan Kepada</div>
        <div class="info-value">{{ $invoice->client->name }}</div>
        @if($invoice->client->company_name)
            <div style="font-size:10px; color:#475569;">{{ $invoice->client->company_name }}</div>
        @endif
        @if($invoice->client->address || $invoice->client->city)
            <div style="font-size:9.5px; color:#64748b; margin-top:3px;">
                {{ $invoice->client->address }}{{ $invoice->client->city ? ', ' . $invoice->client->city : '' }}
            </div>
        @endif
        @if($invoice->client->phone)
            <div style="font-size:9.5px; color:#64748b;">{{ $invoice->client->phone }}</div>
        @endif
        @if($invoice->client->email)
            <div style="font-size:9.5px; color:#64748b;">{{ $invoice->client->email }}</div>
        @endif
    </div>
    <div class="info-cell">
        <div class="info-row">
            <div class="k">No. Invoice</div>
            <div class="v">: {{ $invoice->invoice_number }}</div>
        </div>
        @if($invoice->project)
            <div class="info-row">
                <div class="k">Ref. Projek</div>
                <div class="v">: {{ $invoice->project->project_code }}</div>
            </div>
        @endif
        <div class="info-row">
            <div class="k">Tanggal Invoice</div>
            <div class="v">: {{ \Carbon\Carbon::parse($invoice->issue_date)->translatedFormat('d F Y') }}</div>
        </div>
        <div class="info-row">
            <div class="k">Jatuh Tempo</div>
            <div class="v">: {{ \Carbon\Carbon::parse($invoice->due_date)->translatedFormat('d F Y') }}</div>
        </div>
        <div class="info-row">
            <div class="k">Status</div>
            <div class="v">:
                <span class="status-pill {{ $invoice->status }}">{{ $statusLabels[$invoice->status] ?? strtoupper($invoice->status) }}</span>
            </div>
        </div>
        @if($invoice->paid_date)
            <div class="info-row">
                <div class="k">Tanggal Bayar</div>
                <div class="v">: {{ \Carbon\Carbon::parse($invoice->paid_date)->translatedFormat('d F Y') }}</div>
            </div>
        @endif
    </div>
</div>

{{-- TABEL ITEM --}}
<table class="items-table">
    <thead>
        <tr>
            <th style="width:30px;" class="center">#</th>
            <th>Deskripsi</th>
            <th style="width:50px;" class="center">Qty</th>
            <th style="width:50px;" class="center">Satuan</th>
            <th style="width:110px;" class="right">Harga</th>
            <th style="width:120px;" class="right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->items as $idx => $item)
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td>
                    <div class="item-desc-bold">{{ $item->description }}</div>
                </td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="center">{{ $item->unit }}</td>
                <td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- TOTALS --}}
<div class="totals-wrap">
    <div class="totals-spacer"></div>
    <div class="totals-box">
        <table class="totals-table">
            <tr>
                <td class="label">Subtotal</td>
                <td class="value">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($invoice->tax_percent > 0)
                <tr>
                    <td class="label">Pajak ({{ rtrim(rtrim(number_format($invoice->tax_percent, 2, ',', '.'),'0'),',') }}%)</td>
                    <td class="value">Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
            @if($invoice->discount > 0)
                <tr>
                    <td class="label">Diskon</td>
                    <td class="value">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr style="border-top:1px solid #e2e8f0;">
                <td class="label" style="font-weight:bold; color:#1e3a5f;">Total Proyek</td>
                <td class="value" style="color:#1e3a5f;">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
            </tr>

            @if($isDp)
                <tr>
                    <td class="label">DP yang ditagih</td>
                    <td class="value" style="color:#3b82f6;">Rp {{ number_format($invoice->dp_paid, 0, ',', '.') }}</td>
                </tr>
                <tr class="grand">
                    <td class="label">TOTAL BAYAR DP</td>
                    <td class="value">Rp {{ number_format($amountToPay, 0, ',', '.') }}</td>
                </tr>
            @elseif($isPelunasan)
                <tr>
                    <td class="label">DP sudah dibayar</td>
                    <td class="value" style="color:#10b981;">- Rp {{ number_format($invoice->dp_paid, 0, ',', '.') }}</td>
                </tr>
                <tr class="grand">
                    <td class="label">TOTAL PELUNASAN</td>
                    <td class="value">Rp {{ number_format($amountToPay, 0, ',', '.') }}</td>
                </tr>
            @else
                <tr class="grand">
                    <td class="label">TOTAL BAYAR</td>
                    <td class="value">Rp {{ number_format($amountToPay, 0, ',', '.') }}</td>
                </tr>
            @endif
        </table>
    </div>
</div>

{{-- TERBILANG --}}
<div class="terbilang">
    <strong>Terbilang:</strong> {{ Terbilang::rupiah($amountToPay) }}
</div>

{{-- METODE PEMBAYARAN (dari payment_methods table) --}}
@if($paymentMethods->count() > 0 && !in_array($invoice->status, ['paid','cancelled']))
<div class="payment-section">
    <div class="section-title">💳 Informasi Pembayaran</div>
    <div style="font-size:9.5px; color:#475569; margin-bottom:6px;">Mohon transfer ke salah satu rekening berikut:</div>
    <table class="payment-table">
        <thead>
            <tr>
                <th>Nama Bank / E-Wallet</th>
                <th>Nomor Rekening</th>
                <th>Atas Nama</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paymentMethods as $pm)
                <tr>
                    <td class="bank-name">{{ $pm->bank_name }}</td>
                    <td class="account-no">{{ $pm->account_number }}</td>
                    <td>{{ $pm->account_holder }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- NOTES --}}
@if($invoice->notes)
    <div class="notes-box">
        <strong>Catatan:</strong> {!! nl2br(e($invoice->notes)) !!}
    </div>
@endif

{{-- FOOTER --}}
<div class="footer">
    Terima kasih atas kepercayaan Anda kepada <span class="footer-brand">{{ $company->company_name ?? 'CRMKita' }}</span>.
    @if($company->company_website) | {{ $company->company_website }} @endif
    @if($company->company_email) | {{ $company->company_email }} @endif
</div>

</div> {{-- /.page-wrapper --}}
</body>
</html>
