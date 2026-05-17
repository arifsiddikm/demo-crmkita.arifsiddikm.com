@extends('layouts.admin')
@section('title', 'Buat Invoice')
@section('page-title', 'Buat Invoice Baru')
@section('breadcrumb', 'CRMKita › Invoice › Buat')

@section('content')
<div style="max-width:900px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">🧾 Form Invoice Baru</div>
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.invoices.store') }}" method="POST" id="invoiceForm">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                    <div class="form-group">
                        <label class="form-label">Klien <span class="required">*</span></label>
                        <select name="client_id" class="form-select" required>
                            <option value="">-- Pilih Klien --</option>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id',request('client_id'))==$c->id?'selected':'' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Projek (Opsional)</label>
                        <select name="project_id" class="form-select">
                            <option value="">-- Pilih Projek --</option>
                            @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ old('project_id',request('project_id'))==$p->id?'selected':'' }}>{{ $p->name }} ({{ $p->client->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Invoice <span class="required">*</span></label>
                        <input type="text" name="issue_date" class="form-input datepicker" autocomplete="off" value="{{ old('issue_date', now()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jatuh Tempo <span class="required">*</span></label>
                        <input type="text" name="due_date" class="form-input datepicker" autocomplete="off" value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach(['draft'=>'Draft','sent'=>'Terkirim','dp_paid'=>'DP Dibayar','partial'=>'Bayar Sebagian','paid'=>'Lunas','overdue'=>'Jatuh Tempo','cancelled'=>'Dibatalkan'] as $val=>$label)
                            <option value="{{ $val }}" {{ old('status','draft')==$val?'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <div style="display:flex; align-items:center; gap:10px; padding:12px 16px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px;">
                            <span style="font-size:18px;">💳</span>
                            <div style="flex:1; font-size:13px; color:#1e3a8a;">
                                Metode pembayaran (rekening bank & e-wallet) akan ditampilkan otomatis di PDF invoice dari halaman <a href="{{ route('admin.payment-methods.index') }}" target="_blank" style="color:#1e40af; font-weight:600; text-decoration:underline;">Metode Pembayaran</a>.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Item Rows --}}
                <div style="margin-bottom:20px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                        <div style="font-size:14px;font-weight:700;color:#0f172a;">🛒 Item / Layanan</div>
                        <button type="button" onclick="addItem()" class="btn btn-secondary btn-sm">+ Tambah Item</button>
                    </div>

                    <div style="background:#f8fafc;border-radius:12px;overflow:hidden;border:1px solid #e8edf3;">
                        <div style="display:grid;grid-template-columns:1fr 80px 100px 120px 130px 40px;gap:0;background:#f1f5f9;padding:10px 16px;">
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Deskripsi</span>
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Qty</span>
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Satuan</span>
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Harga Satuan</span>
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Subtotal</span>
                            <span></span>
                        </div>
                        <div id="itemRows" style="padding:8px 16px;">
                            <!-- Items injected by JS -->
                        </div>
                    </div>
                </div>

                {{-- Totals --}}
                <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
                    <div style="width:320px;">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;">
                            <div>
                                <label class="form-label">PPN / Pajak (%)</label>
                                <input type="number" name="tax_percent" id="taxPercent" class="form-input" value="{{ old('tax_percent',0) }}" min="0" max="100" step="0.5" oninput="calcTotal()">
                            </div>
                            <div>
                                <label class="form-label">Diskon (Rp)</label>
                                <div style="position:relative;">
                                    <span style="position:absolute;left:8px;top:50%;transform:translateY(-50%);font-size:11px;font-weight:600;color:#64748b;pointer-events:none;">Rp</span>
                                    <input type="text" id="discountDisplay" class="form-input" value="{{ old('discount') ? number_format(old('discount'),0,',','.') : '0' }}" autocomplete="off" style="padding-left:28px;">
                                </div>
                                <input type="hidden" name="discount" id="discount" value="{{ old('discount', 0) }}">
                            </div>
                        </div>
                        <div style="background:#f8fafc;border-radius:12px;padding:16px;border:1px solid #e8edf3;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px;color:#64748b;">
                                <span>Subtotal</span><span id="displaySubtotal">Rp 0</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:13px;color:#64748b;">
                                <span>Pajak</span><span id="displayTax">Rp 0</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:13px;color:#64748b;">
                                <span>Diskon</span><span id="displayDiscount">Rp 0</span>
                            </div>
                            <div style="border-top:1.5px solid #e2e8f0;padding-top:10px;display:flex;justify-content:space-between;font-size:16px;font-weight:800;color:#0f172a;">
                                <span>Total</span><span id="displayTotal">Rp 0</span>
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <label class="form-label">DP Dibayar (Rp)</label>
                            <div style="position:relative;">
                                <span style="position:absolute;left:8px;top:50%;transform:translateY(-50%);font-size:11px;font-weight:600;color:#64748b;pointer-events:none;">Rp</span>
                                <input type="text" id="dpDisplay" class="form-input" value="{{ old('dp_paid') ? number_format(old('dp_paid'),0,',','.') : '0' }}" autocomplete="off" style="padding-left:28px;">
                            </div>
                            <input type="hidden" name="dp_paid" id="dpPaid" value="{{ old('dp_paid', 0) }}">
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:13px;font-weight:700;color:#ef4444;">
                            <span>Sisa Tagihan</span><span id="displayRemaining">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div class="form-group">
                        <label class="form-label">Tanggal Pembayaran</label>
                        <input type="text" name="paid_date" class="form-input datepicker" autocomplete="off" value="{{ old('paid_date') }}" placeholder="Jika sudah dibayar">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catatan Invoice</label>
                        <textarea name="notes" class="form-textarea" rows="2" placeholder="Catatan untuk klien...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Invoice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemCount = 0;
const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

// Format angka jadi display rupiah (titik ribuan)
function fmtDisplay(n) { return Math.round(n).toLocaleString('id-ID'); }
function parseNum(str)  { return parseFloat(String(str || '0').replace(/\./g, '').replace(',','.')) || 0; }

function addItem(desc='', qty=1, unit='item', price=0) {
    const i = itemCount++;
    const priceDisplay = price ? fmtDisplay(price) : '';
    const row = document.createElement('div');
    row.id = 'item-row-' + i;
    row.style.cssText = 'display:grid;grid-template-columns:1fr 80px 100px 130px 140px 40px;gap:8px;align-items:center;padding:8px 0;border-bottom:1px solid #f1f5f9;';
    row.innerHTML = `
        <input type="text" name="items[${i}][description]" class="form-input" placeholder="Nama layanan / produk" value="${escHtml(desc)}" required style="font-size:13px;padding:8px 12px;">
        <input type="number" name="items[${i}][quantity]" class="form-input" value="${qty}" min="1" style="font-size:13px;padding:8px 10px;text-align:center;" oninput="calcItemTotal(${i});calcTotal()">
        <input type="text" name="items[${i}][unit]" class="form-input" value="${escHtml(unit)}" placeholder="item" style="font-size:13px;padding:8px 10px;text-align:center;">
        <div style="position:relative;">
            <span style="position:absolute;left:8px;top:50%;transform:translateY(-50%);font-size:11px;font-weight:600;color:#64748b;pointer-events:none;">Rp</span>
            <input type="text" class="form-input price-input-${i}" placeholder="0"
                   value="${priceDisplay}" autocomplete="off"
                   style="font-size:13px;padding:8px 10px 8px 28px;"
                   oninput="formatPriceInput(this,${i})">
            <input type="hidden" name="items[${i}][price]" class="price-hidden-${i}" value="${price}">
        </div>
        <div id="item-total-${i}" style="font-size:13px;font-weight:700;color:#0f172a;text-align:right;padding-right:4px;">${price ? fmt(qty*price) : 'Rp 0'}</div>
        <button type="button" onclick="removeItem(${i})" style="background:#fee2e2;border:none;border-radius:8px;width:32px;height:32px;cursor:pointer;color:#ef4444;font-size:18px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">×</button>
    `;
    document.getElementById('itemRows').appendChild(row);
    calcTotal();
}

function escHtml(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function formatPriceInput(input, i) {
    const raw = input.value.replace(/\./g,'').replace(/[^0-9]/g,'');
    const cursor = input.selectionStart;
    const before = input.value.length;
    input.value = raw ? fmtDisplay(raw) : '';
    const diff = input.value.length - before;
    input.setSelectionRange(cursor + diff, cursor + diff);
    // Update hidden
    const hidden = document.querySelector(`.price-hidden-${i}`);
    if (hidden) hidden.value = raw || 0;
    calcItemTotal(i);
    calcTotal();
}

function calcItemTotal(i) {
    const qty   = parseFloat(document.querySelector(`[name="items[${i}][quantity]"]`)?.value || 0);
    const price = parseFloat(document.querySelector(`.price-hidden-${i}`)?.value || 0);
    const el    = document.getElementById('item-total-' + i);
    if (el) el.textContent = fmt(qty * price);
}

function removeItem(i) {
    document.getElementById('item-row-' + i)?.remove();
    calcTotal();
}

function calcTotal() {
    let subtotal = 0;
    // Sum all hidden price inputs × quantity
    document.querySelectorAll('[name^="items["]').forEach(el => {
        const match = el.name.match(/items\[(\d+)\]\[quantity\]/);
        if (match) {
            const idx   = match[1];
            const qty   = parseFloat(el.value || 0);
            const price = parseFloat(document.querySelector(`.price-hidden-${idx}`)?.value || 0);
            subtotal += qty * price;
        }
    });

    const taxPct    = parseFloat(document.getElementById('taxPercent').value || 0);
    const discRaw   = parseNum(document.getElementById('discountDisplay')?.value || document.getElementById('discount')?.value || 0);
    const dpRaw     = parseNum(document.getElementById('dpDisplay')?.value || document.getElementById('dpPaid')?.value || 0);
    const taxAmt    = (subtotal * taxPct) / 100;
    const total     = subtotal + taxAmt - discRaw;
    const remaining = total - dpRaw;

    document.getElementById('displaySubtotal').textContent  = fmt(subtotal);
    document.getElementById('displayTax').textContent       = fmt(taxAmt);
    document.getElementById('displayDiscount').textContent  = fmt(discRaw);
    document.getElementById('displayTotal').textContent     = fmt(total);
    document.getElementById('displayRemaining').textContent = fmt(Math.max(remaining, 0));
}

// Rupiah input for discount and dp fields
function initRupiahField(displayId, hiddenId) {
    const display = document.getElementById(displayId);
    const hidden  = document.getElementById(hiddenId);
    if (!display || !hidden) return;
    display.addEventListener('input', function() {
        const raw = this.value.replace(/\./g,'').replace(/[^0-9]/g,'');
        const cursor = this.selectionStart, before = this.value.length;
        this.value = raw ? fmtDisplay(raw) : '';
        const diff = this.value.length - before;
        this.setSelectionRange(cursor+diff, cursor+diff);
        hidden.value = raw || 0;
        calcTotal();
    });
}
initRupiahField('discountDisplay','discount');
initRupiahField('dpDisplay','dpPaid');

// Start with 1 item
addItem();
</script>
@endpush
