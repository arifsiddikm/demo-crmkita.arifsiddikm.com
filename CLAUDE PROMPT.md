# CLAUDE PROMPT — CRMKita (PRD Lengkap)

> Upload file ini ke Claude dan minta untuk membangun website CRMKita dari awal.
> Semua kredensial sensitif (password, API key, SMTP) harus diisi sendiri setelah project di-generate.

---

## Instruksi untuk Claude

Bantu saya membangun website **CRMKita** — sistem manajemen klien (CRM) berbasis web menggunakan Laravel dan Tailwind CSS. Baca seluruh PRD di bawah ini, lalu generate file-file yang diperlukan. Kirim dalam format ZIP, hanya file yang relevan dan dibuat (bukan file default Laravel yang tidak diubah).

---

## Konsep Umum Project

- **Nama:** CRMKita
- **Deskripsi:** Sistem manajemen klien profesional untuk freelancer, agensi, dan UKM Indonesia
- **Tech Stack:**
  - Laravel 13 (MVC biasa, tanpa Filament)
  - Tailwind CSS via CDN (`cdn.tailwindcss.com`) — **PENTING: jangan gunakan `@apply`, semua custom CSS ditulis native di `<style>` tag**
  - MySQL
  - SweetAlert2 (untuk confirm logout, hapus data, dsb)
  - CKEditor 4 (untuk textarea rich text: catatan, deskripsi, deliverables)
  - DomPDF (`barryvdh/laravel-dompdf`) untuk generate PDF invoice & SPK
  - PHPMailer untuk pengiriman email notifikasi
  - Chart.js untuk chart di dashboard
- **Nuansa warna:** Biru navy (`#1e3a5f`) + putih, dengan aksen biru (`#3b82f6`)
- **Database:** MySQL
- **Keamanan:** CSRF, auth middleware, policy, middleware SuperAdmin, middleware ActiveUser

---

## Aturan Teknis Wajib

1. **Tailwind via CDN** — tidak ada build process, tidak ada `@apply`
2. **Semua konfirmasi** (hapus, logout) wajib pakai SweetAlert2
3. **Textarea deskripsi/konten panjang** wajib pakai CKEditor 4
4. **PHPMailer SMTP** — konfigurasi: `smtp.hostinger.com`, SSL, port `465`. Email, password, dan email admin diisi sendiri di `.env`
5. **Logo, favicon, dan meta SEO** wajib ada di setiap halaman
6. **Halaman login** ada tombol autofill (autofill form email + password, login tetap manual klik tombol)
7. **Logout** pakai SweetAlert confirm
8. **Desain form input, button, checkbox, radio** harus konsisten dan ada styling-nya — jangan sampai ada elemen HTML tanpa desain
9. **Sidebar** harus punya desain yang rapi, tidak acak
10. **Migrations users** harus include table `sessions` dan `password_reset_tokens` dalam satu file
11. **Soft delete** pada: clients, projects, invoices, invoice_items, spk, notes, payment_methods
12. **Locale** Laravel di `config/app.php` set ke `id`
13. README.md dengan tutorial instalasi singkat dan info login

---

## Struktur Halaman & Fitur

### A. Landing Page (Publik — `/`)

Halaman marketing untuk menjual software CRMKita. Konten:

1. **Navbar** — logo CRMKita, link ke section, tombol "Login"
2. **Hero Section**
   - Background: grid pattern + gambar dari Unsplash (tema teknologi/bisnis)
   - Teks headline + subheadline
   - Box animasi di samping (mock UI CRM bergerak)
   - CTA button ke WhatsApp: `6289514392694`
3. **Section: Tentang CRMKita**
   - Teks deskripsi di kiri
   - Box animasi di kanan (mock form input data bergerak)
4. **Section: Statistik** — jumlah pembeli, pengguna, projek dikelola, dll
5. **Section: Cara Penggunaan**
   - List timeline di kiri (bisa diklik)
   - Box animasi di kanan bergantian sesuai urutan timeline (jeda 2 detik per step, bisa diklik manual)
6. **Section: Fitur Unggulan** — grid card fitur
7. **Section: Testimoni** — auto-running marquee (infinite scroll)
8. **Section: CTA** — box gradasi kompleks, ajak beli/hubungi
9. **Section: Kontak**
   - Form: nama, email, telepon, pesan
   - Submit → kirim ke email admin via PHPMailer
   - Info kontak (WhatsApp, email)
10. **Footer**

---

### B. Auth

- **`GET /login`** — form login dengan tombol autofill akun admin (autofill saja, tombol login tetap manual)
- **`POST /login`** — proses login
- **`POST /logout`** — logout dengan SweetAlert confirm

---

### C. Admin Panel (`/admin/*`)

Layout: sidebar + header + konten. Sidebar responsif (bisa collapse). Tema warna per-user (dari `user_preferences`).

#### C1. Dashboard (`/admin/dashboard`)
- Widget: Total Klien, Projek Aktif, Invoice Pending, Total Revenue (bulan ini)
- Chart: Revenue per bulan (line/bar), Status Projek (donut/pie)
- Table: Aktivitas Terbaru (10 terakhir)
- Card: Projek aktif vs selesai, Invoice overdue

#### C2. Data Klien (`/admin/clients`)
- **Index:** tabel list, filter status, search
- **Create/Edit:** form lengkap (nama, email, telp, NIK, alamat, kota, perusahaan, jabatan, NPWP, avatar upload, catatan, status)
- **Show:** detail klien + list projek & invoice terkait
- **Delete:** soft delete + SweetAlert confirm
- **Status:** `active` / `inactive` / `prospect`

#### C3. Data Projek (`/admin/projects`)
- **Index:** tabel list, filter status, search
- **Create/Edit:** form (nama, kode auto-generate, deskripsi CKEditor, scope of work CKEditor, pilih klien, nilai, DP, status, tanggal mulai, deadline, progress 0-100, catatan)
- **Show:** detail projek + invoice & SPK terkait + progress bar
- **Delete:** soft delete + SweetAlert confirm
- **Status:** `pending` / `in_progress` / `revision` / `completed` / `cancelled`

#### C4. Data Invoice (`/admin/invoices`)
- **Index:** tabel list, filter status, search
- **Create/Edit:** form header (pilih klien, projek opsional, tanggal issue, due date, pajak %, diskon, DP paid, status, catatan, metode bayar) + tabel item dinamis (deskripsi, qty, unit, harga, total — auto-hitung JS)
- **Show:** detail invoice + items + ringkasan pembayaran
- **PDF:** generate & download PDF template invoice resmi (kop perusahaan, items, total, metode bayar, QR/catatan)
- **Update Status:** PATCH endpoint untuk ubah status
- **Delete:** soft delete + SweetAlert confirm
- **Status:** `draft` / `sent` / `dp_paid` / `partial` / `paid` / `overdue` / `cancelled`

#### C5. Data SPK — Surat Perintah Kerja (`/admin/spk`)
- **Index:** tabel list, filter status
- **Create/Edit:** form dinamis (ambil data dari klien & projek yang sudah ada, atau isi manual):
  - Nomor SPK (auto-generate)
  - Pilih klien → auto-fill data diri klien (nama, NIK, alamat, telp)
  - Pilih projek → auto-fill nama projek, nilai
  - Tanggal SPK, mulai, selesai
  - Jenis pekerjaan, durasi hari, jumlah revisi
  - Deskripsi projek (CKEditor)
  - Deliverables (CKEditor)
  - Syarat & Ketentuan (CKEditor)
  - Ketentuan Pembayaran (CKEditor)
  - Ditandatangani oleh (perusahaan), tanggal TTD perusahaan
  - Upload TTD klien (kosong default)
  - Status
- **Show:** detail SPK lengkap
- **PDF:** generate PDF template SPK 8 pasal (formal, kop surat, pasal-pasal, area TTD bawah)
- **Delete:** soft delete + SweetAlert confirm
- **Status:** `draft` / `sent` / `signed` / `active` / `completed` / `cancelled`

#### C6. Data Catatan (`/admin/notes`)
- **Index:** grid card catatan, filter pin/warna/klien/projek
- **Create/Edit:** form (judul, konten CKEditor, pilih warna, pin, tautkan ke klien opsional, tautkan ke projek opsional)
- **Toggle Pin:** PATCH endpoint
- **Delete:** soft delete + SweetAlert confirm
- **Scope:** catatan hanya bisa dilihat/edit oleh pembuatnya (NotePolicy)

#### C7. Metode Pembayaran (`/admin/payment-methods`)
- **Index:** tabel list dengan status aktif/nonaktif
- **Create/Edit:** form (tipe: bank/ewallet, nama bank, nomor rekening, nama pemilik, logo opsional, catatan, urutan)
- **Toggle Aktif:** PATCH endpoint
- **Delete:** soft delete + SweetAlert confirm

#### C8. Profil (`/admin/profile`)
- Form update: nama, email, telepon, bio, avatar upload
- Form ganti password (password lama, baru, konfirmasi)

#### C9. Pengaturan Perusahaan (`/admin/settings`)
- Tab/section: Data Perusahaan (nama, email, telp, alamat, website, NPWP, deskripsi, logo upload)
- Tab/section: Tema (warna primary, accent, sidebar — color picker; mode light/dark; ukuran font)
- Upload/update tanda tangan perusahaan (untuk PDF SPK & Invoice)
- Perubahan tema hanya berlaku untuk user yang login (per-user, tidak global)

#### C10. Manajemen Akun (`/admin/accounts`) — Superadmin Only
- **Index:** tabel semua akun admin
- **Create:** form (nama, email, password, role, status aktif)
- **Edit:** ubah data + reset password
- **Toggle Aktif/Nonaktif**
- **Delete:** SweetAlert confirm

---

## Database Schema

### Table: `users`
`id, name, email, password, role (admin|superadmin), avatar, phone, bio, is_active, email_verified_at, remember_token, timestamps`

### Table: `password_reset_tokens`
`email (PK), token, created_at`

### Table: `sessions`
`id (PK), user_id (nullable), ip_address, user_agent, payload, last_activity`

> ⚠️ Ketiga table di atas harus dalam **satu file migration** (`0001_01_01_000000_create_users_table.php`)

### Table: `clients`
`id, name, email, phone, nik, address, city, company_name, company_position, npwp, avatar, notes, status (active|inactive|prospect), created_by (FK users), timestamps, soft_deletes`

### Table: `projects`
`id, project_code (unique), name, description, scope_of_work, client_id (FK), value, dp_amount, status (pending|in_progress|revision|completed|cancelled), start_date, deadline, completed_date, progress (0-100), notes, created_by (FK users), timestamps, soft_deletes`

### Table: `invoices`
`id, invoice_number (unique), client_id (FK), project_id (FK nullable), issue_date, due_date, subtotal, tax_percent, tax_amount, discount, total, dp_paid, remaining, status (draft|sent|dp_paid|partial|paid|overdue|cancelled), notes, payment_method, paid_date, created_by (FK users), timestamps, soft_deletes`

### Table: `invoice_items`
`id, invoice_id (FK), description, quantity, unit, price, total, timestamps`

### Table: `spk`
`id, spk_number (unique), client_id (FK), project_id (FK nullable), spk_date, start_date, end_date, client_name, client_nik, client_address, client_phone, project_name, project_value, project_description, deliverables, terms_conditions, payment_terms, job_type, duration_days, revision_count, company_signature, client_signature, signed_by_company, company_signed_date, client_signed_date, status (draft|sent|signed|active|completed|cancelled), notes, created_by (FK users), timestamps, soft_deletes`

### Table: `notes`
`id, title, content (longText), color, is_pinned, client_id (FK nullable), project_id (FK nullable), created_by (FK users), timestamps, soft_deletes`

### Table: `activities`
`id, user_id (FK), type, title, description, model_type, model_id, timestamps`

### Table: `contact_messages`
`id, name, email, phone, subject, message, is_read, timestamps`

### Table: `user_preferences`
`id, user_id (FK), primary_color, accent_color, sidebar_color, theme_mode (light|dark), font_size (sm|md|lg), sidebar_collapsed, timestamps`

### Table: `company_settings`
`id, company_name, company_email, company_phone, company_address, company_website, company_npwp, company_description, company_logo, signature_image, timestamps`

### Table: `payment_methods`
`id, type (bank|ewallet), bank_name, account_number, account_holder, logo, notes, is_active, sort_order, timestamps, soft_deletes`

---

## Seeder Data Dummy

Buat seeder dengan data realistis:
- **4 user:** 1 superadmin (`admin@crmkita.com / admin123`), 3 admin (staff, sales, finance)
- **User preferences** per user dengan warna tema berbeda
- **1 company setting** default
- **7 metode pembayaran** (Mandiri, BCA, BNI, BRI, OVO, Dana, GoPay)
- **10 klien** dengan variasi status
- **15 projek** dengan variasi status & progress
- **16 invoice** dengan semua variasi status
- **10 SPK** dengan variasi status
- **15 catatan** dengan variasi warna & pin
- **25 aktivitas** log dummy
- **5 pesan kontak** dummy

---

## Routes Structure

```
GET  /                          → Landing page
POST /contact                   → Kirim pesan kontak (PHPMailer)
GET  /login                     → Form login
POST /login                     → Proses login
POST /logout                    → Logout

GET  /admin/dashboard
Resource /admin/clients          (CRUD)
Resource /admin/projects         (CRUD)
Resource /admin/invoices         (CRUD)
GET  /admin/invoices/{id}/pdf
PATCH /admin/invoices/{id}/status
Resource /admin/spk              (CRUD)
GET  /admin/spk/{id}/pdf
Resource /admin/notes            (CRUD)
PATCH /admin/notes/{id}/pin
Resource /admin/payment-methods  (CRUD, except show)
PATCH /admin/payment-methods/{id}/toggle
GET  /admin/profile
PUT  /admin/profile
PUT  /admin/profile/password
GET  /admin/settings
PUT  /admin/settings
PUT  /admin/settings/theme
PUT  /admin/settings/signature
Resource /admin/accounts         (CRUD, except show — superadmin only)
POST /admin/ckeditor/upload
```

---

## File yang Perlu Di-generate

Kirim hanya file yang dibuat/dimodifikasi (bukan file default Laravel):

```
app/
  Helpers/Terbilang.php
  Http/
    Controllers/
      AuthController.php
      LandingController.php
      Admin/
        DashboardController.php
        ClientController.php
        ProjectController.php
        InvoiceController.php
        SpkController.php
        NoteController.php
        PaymentMethodController.php
        ProfileController.php
        SettingController.php
        AccountController.php
        CKEditorUploadController.php
    Middleware/
      ActiveUser.php
      SuperAdmin.php
  Models/
    User.php, Client.php, Project.php, Invoice.php, InvoiceItem.php
    Spk.php, Note.php, Activity.php, ContactMessage.php
    UserPreference.php, CompanySetting.php, PaymentMethod.php
  Policies/NotePolicy.php
  Providers/AppServiceProvider.php

database/
  migrations/ (semua file migration)
  seeders/DatabaseSeeder.php

resources/views/
  layouts/admin.blade.php
  auth/login.blade.php
  landing/index.blade.php
  admin/dashboard/index.blade.php
  admin/clients/ (index, create, edit, show)
  admin/projects/ (index, create, edit, show)
  admin/invoices/ (index, create, edit, show, pdf)
  admin/spk/ (index, create, edit, show, pdf)
  admin/notes/index.blade.php
  admin/payment_methods/ (index, create, edit)
  admin/settings/ (profile, company, accounts, accounts-create, accounts-edit)

routes/web.php
public/images/logo.svg
public/images/favicon.svg
public/js/crmkita.js
.env.example
README.md
```

---

## Catatan Penting

- **Jangan sertakan password/API key/kredensial** dalam file apapun. Gunakan placeholder di `.env.example`
- PHPMailer: konfigurasi SMTP diisi user sendiri via `.env`
- CKEditor: gunakan CDN CKEditor 4 (bukan 5) agar tidak perlu build process
- Tailwind: CDN saja, tidak ada `npm install tailwind`
- Untuk PDF SPK: template 8 pasal formal, ada kop surat, pasal-pasal dinamis, area TTD 2 pihak di bawah
- Untuk PDF Invoice: template resmi dengan kop, tabel items, total, metode pembayaran, catatan
- Logo & favicon: SVG sederhana dengan teks "CRMKita" nuansa biru navy
- Semua halaman: include meta tag SEO (title, description, og:tags)
