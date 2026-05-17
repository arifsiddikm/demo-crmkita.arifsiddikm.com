@extends('layouts.admin')
@section('title', 'Edit Invoice')
@section('page-title', 'Edit Invoice')
@section('breadcrumb', 'CRMKita › Invoice › Edit')

@section('content')
<div style="max-width:900px;">
    <div class="card">
        <div class="card-header">
            <div class="card-title">✏️ Edit: {{ $invoice->invoice_number }}</div>
            <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" id="invoiceForm">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                    <div class="form-group">
                        <label class="form-label">Klien <span class="required">*</span></label>
                        <select name="client_id" class="form-select" required>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id',$invoice->client_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Projek</label>
                        <select name="project_id" class="form-select">
                            <option value="">-- Tanpa Projek --</option>
                            @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ old('project_id',$invoice->project_id)==$p->id?'selected':'' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Invoice <span class="required">*</span></label>
                        <input type="text" name="issue_date" class="form-input datepicker" autocomplete="off" value="{{ old('issue_date',$invoice->issue_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jatuh Tempo <span class="required">*</span></label>
                        <input type="text" name="due_date" class="form-input datepicker" autocomplete="off" value="{{ old('due_date',$invoice->due_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach(['draft'=>'Draft','sent'=>'Terkirim','dp_paid'=>'DP Dibayar','partial'=>'Bayar Sebagian','paid'=>'Lunas','overdue'=>'Jatuh Tempo','cancelled'=>'Dibatalkan'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status',$invoice->status)==$v?'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <div style="display:flex; align-items:center; gap:10px; padding:12px 16px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px;">
                            <span style="font-size:18px;">💳</span>
                            <div style="flex:1; font-size:13px; color:#1e3a8a;">
                                Metode pembayaran ditarik otomatis dari <a href="{{ route('admin.payment-methods.index') }}" target="_blank" style="color:#1e40af; font-weight:600; text-decoration:underline;">halaman Metode Pembayaran</a> saat PDF di-download.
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
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Harga</span>
                            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Subtotal</span>
                            <span></span>
                        </div>
                        <div id="itemRows" style="padding:8px 16px;"></div>
                    </div>
                </div>

                {{-- Totals --}}
                <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
                    <div style="width:320px;">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;">
                            <div>
                                <label class="form-label">PPN (%)</label>
                                <input type="number" name="tax_percent" id="taxPercent" class="form-input" value="{{ old('tax_percent',$invoice->tax_percent) }}" min="0" max="100" step="0.5" oninput="calcTotal()">
                            </div>
                            <div>
                                <label class="form-label">Diskon (Rp)</label>
                                <input type="number" name="discount" id="discount" class="form-input" value="{{ old('discount',$invoice->discount) }}" min="0" oninput="calcTotal()">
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
                            <input type="number" name="dp_paid" id="dpPaid" class="form-input" value="{{ old('dp_paid',$invoice->dp_paid) }}" min="0" oninput="calcTotal()">
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:13px;font-weight:700;color:#ef4444;">
                            <span>Sisa Tagihan</span><span id="displayRemaining">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div class="form-group">
                        <label class="form-label">Tanggal Pembayaran</label>
                        <input type="text" name="paid_date" class="form-input datepicker" autocomplete="off" value="{{ old('paid_date',$invoice->paid_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-textarea" rows="2">{{ old('notes',$invoice->notes) }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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

function addItem(desc='', qty=1, unit='item', price=0) {
    const i = itemCount++;
    const row = document.createElement('div');
    row.id = 'item-row-' + i;
    row.style.cssText = 'display:grid;grid-template-columns:1fr 80px 100px 120px 130px 40px;gap:8px;align-items:center;padding:8px 0;border-bottom:1px solid #f1f5f9;';
    row.innerHTML = `
        <input type="text" name="items[${i}][description]" class="form-input" value="${desc}" required style="font-size:13px;padding:8px 12px;">
        <input type="number" name="items[${i}][quantity]" class="form-input" value="${qty}" min="1" style="font-size:13px;padding:8px 10px;text-align:center;" oninput="calcItemTotal(${i});calcTotal()">
        <input type="text" name="items[${i}][unit]" class="form-input" value="${unit}" placeholder="item" style="font-size:13px;padding:8px 10px;text-align:center;">
        <input type="number" name="items[${i}][price]" class="form-input" value="${price}" min="0" step="1000" style="font-size:13px;padding:8px 10px;" oninput="calcItemTotal(${i});calcTotal()">
        <div id="item-total-${i}" style="font-size:13px;font-weight:600;color:#0f172a;text-align:right;">Rp 0</div>
        <button type="button" onclick="removeItem(${i})" style="background:#fee2e2;border:none;border-radius:8px;width:32px;height:32px;cursor:pointer;color:#ef4444;font-size:16px;display:flex;align-items:center;justify-content:center;">×</button>
    `;
    document.getElementById('itemRows').appendChild(row);
    calcItemTotal(i);
    calcTotal();
}

function calcItemTotal(i) {
    const qty = parseFloat(document.querySelector(`[name="items[${i}][quantity]"]`)?.value || 0);
    const price = parseFloat(document.querySelector(`[name="items[${i}][price]"]`)?.value || 0);
    const el = document.getElementById('item-total-' + i);
    if (el) el.textContent = fmt(qty * price);
}

function removeItem(i) {
    document.getElementById('item-row-' + i)?.remove();
    calcTotal();
}

function calcTotal() {
    let subtotal = 0;
    document.querySelectorAll('[name^="items["]').forEach(el => {
        const match = el.name.match(/items\[(\d+)\]\[quantity\]/);
        if (match) {
            const i = match[1];
            const qty = parseFloat(el.value || 0);
            const price = parseFloat(document.querySelector(`[name="items[${i}][price]"]`)?.value || 0);
            subtotal += qty * price;
        }
    });
    const taxPct = parseFloat(document.getElementById('taxPercent').value || 0);
    const discount = parseFloat(document.getElementById('discount').value || 0);
    const dpPaid = parseFloat(document.getElementById('dpPaid').value || 0);
    const taxAmt = (subtotal * taxPct) / 100;
    const total = subtotal + taxAmt - discount;
    const remaining = total - dpPaid;
    document.getElementById('displaySubtotal').textContent = fmt(subtotal);
    document.getElementById('displayTax').textContent = fmt(taxAmt);
    document.getElementById('displayDiscount').textContent = fmt(discount);
    document.getElementById('displayTotal').textContent = fmt(total);
    document.getElementById('displayRemaining').textContent = fmt(Math.max(remaining, 0));
}

// Pre-populate existing items
const existingItems = @json($invoice->items);
existingItems.forEach(item => {
    addItem(item.description, item.quantity, item.unit, item.price);
});
</script>
@endpush
