/**
 * CRMKita — Helper Format Rupiah & Form Utilities
 * ================================================
 * Auto-format input nominal jadi Rp 1.000.000 saat ketik.
 * Saat submit form, value asli (angka murni) disimpan di hidden input.
 *
 * Cara pakai di form:
 *   <input type="text" class="rupiah-input" data-target="harga" value="0">
 *   <input type="hidden" name="harga" id="harga" value="0">
 *
 * Atau pakai class="rupiah-auto" + name langsung — script bikin hidden otomatis.
 */

(function () {
    'use strict';

    // ============================================================
    // FORMAT FUNCTIONS
    // ============================================================
    window.CRMKita = window.CRMKita || {};

    /**
     * Format angka jadi Rupiah: 1000000 -> "Rp 1.000.000"
     */
    window.CRMKita.formatRupiah = function (value, withPrefix = true) {
        if (value === null || value === undefined || value === '') return withPrefix ? 'Rp 0' : '0';
        const num = parseInt(String(value).replace(/[^0-9]/g, ''), 10) || 0;
        const formatted = num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return withPrefix ? 'Rp ' + formatted : formatted;
    };

    /**
     * Parse string Rupiah jadi angka murni: "Rp 1.000.000" -> 1000000
     */
    window.CRMKita.parseRupiah = function (value) {
        if (!value) return 0;
        return parseInt(String(value).replace(/[^0-9]/g, ''), 10) || 0;
    };

    /**
     * Format angka biasa dengan separator titik: 1000000 -> "1.000.000"
     */
    window.CRMKita.formatNumber = function (value) {
        return window.CRMKita.formatRupiah(value, false);
    };

    // ============================================================
    // AUTO-BIND ke input dengan class .rupiah-input
    // ============================================================
    function bindRupiahInput(input) {
        if (input.dataset.rupiahBound === '1') return;
        input.dataset.rupiahBound = '1';

        // Cari hidden input target
        let targetName = input.dataset.target || input.name;
        let hiddenInput = null;

        if (input.type !== 'hidden' && targetName) {
            // Kalau input ini punya name, ubah jadi data-target dan bikin hidden
            if (input.name === targetName) {
                input.removeAttribute('name');
                hiddenInput = document.querySelector(`input[type="hidden"][name="${targetName}"]`);
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = targetName;
                    hiddenInput.value = window.CRMKita.parseRupiah(input.value);
                    input.parentNode.insertBefore(hiddenInput, input.nextSibling);
                }
            } else {
                hiddenInput = document.querySelector(`#${targetName}, input[name="${targetName}"]`);
            }
        }

        // Init: format value awal
        const rawInitial = window.CRMKita.parseRupiah(input.value);
        input.value = window.CRMKita.formatRupiah(rawInitial, input.dataset.prefix !== 'no');
        if (hiddenInput) hiddenInput.value = rawInitial;

        // Format on input
        input.addEventListener('input', function (e) {
            const cursorPos = input.selectionStart;
            const oldLength = input.value.length;
            const raw = window.CRMKita.parseRupiah(input.value);
            input.value = window.CRMKita.formatRupiah(raw, input.dataset.prefix !== 'no');
            if (hiddenInput) {
                hiddenInput.value = raw;
                // Trigger event di hidden agar code lain (kalkulasi) ikut update
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
            // Reset cursor pos approximation
            const newLength = input.value.length;
            const diff = newLength - oldLength;
            try {
                input.setSelectionRange(cursorPos + diff, cursorPos + diff);
            } catch (err) { /* ignore */ }
        });

        // Block non-numeric chars on keypress
        input.addEventListener('keypress', function (e) {
            const char = String.fromCharCode(e.which);
            if (!/[0-9]/.test(char) && e.which !== 0 && e.which !== 8) {
                e.preventDefault();
            }
        });

        // Format ulang on blur
        input.addEventListener('blur', function () {
            const raw = window.CRMKita.parseRupiah(input.value);
            input.value = window.CRMKita.formatRupiah(raw, input.dataset.prefix !== 'no');
            if (hiddenInput) hiddenInput.value = raw;
        });
    }

    function bindAllRupiahInputs() {
        document.querySelectorAll('.rupiah-input, .rupiah-auto').forEach(bindRupiahInput);
    }

    // Auto-bind saat DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindAllRupiahInputs);
    } else {
        bindAllRupiahInputs();
    }

    // Expose untuk dipanggil manual setelah AJAX/dynamic content
    window.CRMKita.bindRupiahInputs = bindAllRupiahInputs;

    // ============================================================
    // CKEDITOR INIT WITH IMAGE UPLOAD
    // ============================================================
    /**
     * Init CKEditor dengan upload server, paste image, full features.
     * @param {HTMLElement|string} target - selector atau element
     * @param {object} opts - { uploadUrl, csrfToken, height }
     * @returns Promise<ClassicEditor>
     */
    window.CRMKita.initCKEditor = function (target, opts = {}) {
        if (typeof ClassicEditor === 'undefined') {
            console.warn('[CRMKita] ClassicEditor tidak tersedia. Cek script CDN CKEditor.');
            return Promise.reject(new Error('ClassicEditor undefined'));
        }

        const el = typeof target === 'string' ? document.querySelector(target) : target;
        if (!el) return Promise.reject(new Error('CKEditor target not found: ' + target));

        const uploadUrl  = opts.uploadUrl  || el.dataset.uploadUrl  || '/admin/ckeditor/upload';
        const csrfToken  = opts.csrfToken  || document.querySelector('meta[name="csrf-token"]')?.content || '';

        const config = {
            simpleUpload: {
                uploadUrl: uploadUrl,
                withCredentials: true,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            },
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'link', '|',
                    'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'imageUpload', 'blockQuote', 'insertTable', '|',
                    'undo', 'redo',
                ],
            },
            image: {
                toolbar: [
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side',
                    '|',
                    'toggleImageCaption',
                    'imageTextAlternative',
                ],
            },
            table: {
                contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'],
            },
            language: 'id',
        };

        return ClassicEditor.create(el, config)
            .then(editor => {
                // Expose editor instance
                el._ckeditorInstance = editor;
                return editor;
            })
            .catch(err => {
                console.error('[CRMKita] CKEditor init error:', err);
                throw err;
            });
    };

    /**
     * Auto-init semua textarea dengan class .ckeditor-rich
     */
    window.CRMKita.initAllCKEditors = function () {
        document.querySelectorAll('textarea.ckeditor-rich:not([data-ck-bound])').forEach(ta => {
            ta.dataset.ckBound = '1';
            window.CRMKita.initCKEditor(ta).catch(() => {});
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.CRMKita.initAllCKEditors);
    } else {
        window.CRMKita.initAllCKEditors();
    }

    // ============================================================
    // DISABLE AUTOCOMPLETE on all flatpickr inputs
    // ============================================================
    function disableDatepickerAutocomplete() {
        document.querySelectorAll('input.flatpickr, input[data-flatpickr], input.datepicker').forEach(input => {
            input.setAttribute('autocomplete', 'off');
            input.setAttribute('readonly', 'readonly'); // optional: cegah keyboard mobile
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', disableDatepickerAutocomplete);
    } else {
        disableDatepickerAutocomplete();
    }
})();
