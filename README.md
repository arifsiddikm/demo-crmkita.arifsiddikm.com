# CRMKita — Client Relationship Management

Sistem manajemen klien profesional untuk freelancer, agensi, dan UKM. Kelola data klien, projek, invoice, SPK, dan catatan dalam satu platform.

🌐 **Live Demo:** [demo-crmkita.arifsiddikm.com](https://demo-crmkita.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel 13
- **Database:** MySQL
- **Frontend:** Tailwind CSS CDN · SweetAlert2 · Chart.js
- **Rich Text Editor:** CKEditor 4
- **PDF Generator:** DomPDF (barryvdh/laravel-dompdf)
- **Email:** PHPMailer (SMTP)

---

## Fitur

**Landing Page Publik**
- Hero section animasi, tentang CRMKita, statistik pengguna
- Timeline cara penggunaan, daftar fitur, testimoni marquee
- Form kontak (terkirim ke email via PHPMailer)
- CTA ke WhatsApp

**Admin Panel** (`/admin/dashboard`)
- Dashboard: widget statistik, chart revenue & klien, log aktivitas
- CRUD Data Klien (status: active / inactive / prospect)
- CRUD Data Projek (progress, status, scope of work)
- CRUD Invoice + generate PDF + update status pembayaran
- CRUD SPK (Surat Perintah Kerja) + generate PDF 8 pasal
- Catatan bebas dengan CKEditor, warna, pin, filter
- Kelola Metode Pembayaran (bank & e-wallet)
- Pengaturan Profil & tema per-user (warna, dark/light mode)
- Pengaturan Data Perusahaan + tanda tangan digital
- Manajemen Akun (superadmin only)

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/crmkita.git
cd crmkita

# 2. Install dependencies
composer install

# 3. Copy dan konfigurasi .env
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database MySQL
# Buat database baru, lalu atur DB_* di .env
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login Admin

```
URL   : http://localhost:8000/login
Email : admin@crmkita.com
Pass  : admin123
```

> Tersedia juga akun: `staff@crmkita.com / staff123` dan `sales@crmkita.com / sales123`

---

## Konfigurasi MySQL

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crmkita
DB_USERNAME=root
DB_PASSWORD=
```

---

### Support me on

<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
