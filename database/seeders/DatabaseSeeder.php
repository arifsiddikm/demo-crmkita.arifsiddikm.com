<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserPreference;
use App\Models\CompanySetting;
use App\Models\Client;
use App\Models\Project;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Spk;
use App\Models\Note;
use App\Models\Activity;
use App\Models\PaymentMethod;
use App\Models\ContactMessage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. USERS (4 akun: 1 superadmin + 3 admin dengan tema beda)
        // ============================================================
        $admin = User::firstOrCreate(['email' => 'admin@crmkita.com'], [
            'name' => 'Admin CRMKita', 'password' => Hash::make('admin123'),
            'role' => 'superadmin', 'phone' => '6289514392694', 'is_active' => true,
        ]);
        $staff = User::firstOrCreate(['email' => 'staff@crmkita.com'], [
            'name' => 'Staff CRMKita', 'password' => Hash::make('staff123'),
            'role' => 'admin', 'phone' => '6281234567890', 'is_active' => true,
        ]);
        $sales = User::firstOrCreate(['email' => 'sales@crmkita.com'], [
            'name' => 'Sales Manager', 'password' => Hash::make('sales123'),
            'role' => 'admin', 'phone' => '6281298765432', 'is_active' => true,
        ]);
        $finance = User::firstOrCreate(['email' => 'finance@crmkita.com'], [
            'name' => 'Finance Officer', 'password' => Hash::make('finance123'),
            'role' => 'admin', 'phone' => '6281122334455', 'is_active' => false, // contoh inactive
        ]);

        // Preferences (warna tema beda-beda biar bisa tes)
        UserPreference::updateOrCreate(['user_id' => $admin->id], [
            'primary_color' => '#1e3a5f', 'accent_color' => '#3b82f6',
            'sidebar_color' => '#0f2744', 'theme_mode' => 'light', 'font_size' => 'md',
        ]);
        UserPreference::updateOrCreate(['user_id' => $staff->id], [
            'primary_color' => '#14532d', 'accent_color' => '#22c55e',
            'sidebar_color' => '#052e16', 'theme_mode' => 'light', 'font_size' => 'md',
        ]);
        UserPreference::updateOrCreate(['user_id' => $sales->id], [
            'primary_color' => '#7c2d12', 'accent_color' => '#f97316',
            'sidebar_color' => '#431407', 'theme_mode' => 'light', 'font_size' => 'md',
        ]);
        UserPreference::updateOrCreate(['user_id' => $finance->id], [
            'primary_color' => '#581c87', 'accent_color' => '#a855f7',
            'sidebar_color' => '#3b0764', 'theme_mode' => 'dark', 'font_size' => 'lg',
        ]);

        // ============================================================
        // 2. COMPANY SETTINGS
        // ============================================================
        CompanySetting::updateOrCreate(['id' => 1], [
            'company_name'        => 'CRMKita',
            'company_email'       => 'hello@crmkita.com',
            'company_phone'       => '+62 895-1439-2694',
            'company_address'     => 'Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10220',
            'company_website'     => 'https://crmkita.com',
            'company_npwp'        => '99.999.999.9-999.999',
            'company_description' => 'Sistem Manajemen Klien Profesional untuk freelancer, agensi, dan UKM.',
        ]);

        // ============================================================
        // 3. PAYMENT METHODS (data dummy fiktif)
        // ============================================================
        $paymentMethods = [
            ['type' => 'bank',    'bank_name' => 'Bank Mandiri',  'account_number' => '1234567890123',  'account_holder' => 'PT CRMKita Indonesia', 'sort_order' => 1, 'is_active' => true],
            ['type' => 'bank',    'bank_name' => 'Bank BCA',      'account_number' => '9876543210',     'account_holder' => 'PT CRMKita Indonesia', 'sort_order' => 2, 'is_active' => true],
            ['type' => 'bank',    'bank_name' => 'Bank BNI',      'account_number' => '5544332211',     'account_holder' => 'PT CRMKita Indonesia', 'sort_order' => 3, 'is_active' => true],
            ['type' => 'bank',    'bank_name' => 'Bank BRI',      'account_number' => '0123456789012',  'account_holder' => 'PT CRMKita Indonesia', 'sort_order' => 4, 'is_active' => true],
            ['type' => 'ewallet', 'bank_name' => 'OVO',           'account_number' => '081234567890',   'account_holder' => 'CRMKita',             'sort_order' => 5, 'is_active' => true],
            ['type' => 'ewallet', 'bank_name' => 'Dana',          'account_number' => '081234567890',   'account_holder' => 'CRMKita',             'sort_order' => 6, 'is_active' => true],
            ['type' => 'ewallet', 'bank_name' => 'GoPay',         'account_number' => '081234567890',   'account_holder' => 'CRMKita',             'sort_order' => 7, 'is_active' => false], // inactive contoh
        ];
        foreach ($paymentMethods as $pm) {
            PaymentMethod::updateOrCreate(
                ['bank_name' => $pm['bank_name']],
                $pm
            );
        }

        // ============================================================
        // 4. CLIENTS (10 klien dengan status beragam)
        // ============================================================
        $clientsData = [
            ['name' => 'Budi Santoso',    'email' => 'budi@dinkescilegon.go.id',   'phone' => '081234567001', 'company_name' => 'Dinas Kesehatan Cilegon',         'company_position' => 'Kepala Dinas',    'city' => 'Cilegon',     'status' => 'active'],
            ['name' => 'Siti Rahayu',     'email' => 'siti@toko-mawar.com',         'phone' => '081234567002', 'company_name' => 'Toko Mawar Online',               'company_position' => 'Owner',           'city' => 'Jakarta',     'status' => 'active'],
            ['name' => 'Andi Wijaya',     'email' => 'andi@kreativtech.id',         'phone' => '081234567003', 'company_name' => 'KreativTech Studio',              'company_position' => 'CEO',             'city' => 'Bandung',     'status' => 'active'],
            ['name' => 'Maya Putri',      'email' => 'maya@bidanmaya.com',          'phone' => '081234567004', 'company_name' => 'Klinik Bidan Maya',               'company_position' => 'Pemilik',         'city' => 'Surabaya',    'status' => 'active'],
            ['name' => 'Rudi Hartono',    'email' => 'rudi@cv-jaya.com',            'phone' => '081234567005', 'company_name' => 'CV Jaya Konstruksi',              'company_position' => 'Direktur',        'city' => 'Semarang',    'status' => 'active'],
            ['name' => 'Dewi Lestari',    'email' => 'dewi@kafedewi.id',            'phone' => '081234567006', 'company_name' => 'Kafe Dewi',                       'company_position' => 'Owner',           'city' => 'Yogyakarta',  'status' => 'inactive'],
            ['name' => 'Hendra Setiawan', 'email' => 'hendra@ptcahaya.co.id',       'phone' => '081234567007', 'company_name' => 'PT Cahaya Mandiri',               'company_position' => 'Manager IT',      'city' => 'Medan',       'status' => 'prospect'],
            ['name' => 'Linda Anggraini', 'email' => 'linda@bukulapaknet.com',      'phone' => '081234567008', 'company_name' => 'Bukulapak.net',                   'company_position' => 'Founder',         'city' => 'Jakarta',     'status' => 'prospect'],
            ['name' => 'Joko Susilo',     'email' => 'joko@disdik-banten.go.id',    'phone' => '081234567009', 'company_name' => 'Dinas Pendidikan Banten',         'company_position' => 'Sekretaris',      'city' => 'Serang',      'status' => 'active'],
            ['name' => 'Rina Marlina',    'email' => 'rina@batikrina.com',          'phone' => '081234567010', 'company_name' => 'Batik Rina Collection',           'company_position' => 'Owner',           'city' => 'Solo',        'status' => 'active'],
        ];

        $clientIds = [];
        foreach ($clientsData as $i => $cd) {
            $client = Client::updateOrCreate(
                ['email' => $cd['email']],
                array_merge($cd, [
                    'nik'        => '36720315030200' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                    'address'    => 'Alamat ' . $cd['company_name'] . ', ' . $cd['city'],
                    'npwp'       => sprintf('%02d.%03d.%03d.%01d-%03d.%03d', rand(10,99), rand(100,999), rand(100,999), rand(1,9), rand(100,999), rand(100,999)),
                    'notes'      => 'Klien ' . ($cd['status'] === 'prospect' ? 'prospek baru, belum closing.' : ($cd['status'] === 'inactive' ? 'sudah lama tidak ada projek baru.' : 'aktif & loyal.')),
                    'created_by' => $admin->id,
                ])
            );
            $clientIds[] = $client->id;
        }

        // ============================================================
        // 5. PROJECTS (15 projek dengan variasi status & progress)
        // ============================================================
        $projectsData = [
            // active clients (1-5, 9, 10)
            ['client_idx'=>0, 'name'=>'Website Profil Dinas Kesehatan',          'value'=>75_000_000, 'dp'=>37_500_000, 'status'=>'completed',   'progress'=>100, 'days_ago'=>120, 'duration'=>60],
            ['client_idx'=>0, 'name'=>'Sistem Antrean Online RS',                'value'=>120_000_000,'dp'=>60_000_000, 'status'=>'in_progress', 'progress'=>65,  'days_ago'=>45,  'duration'=>90],
            ['client_idx'=>1, 'name'=>'Toko Online Mawar',                       'value'=>25_000_000, 'dp'=>10_000_000, 'status'=>'completed',   'progress'=>100, 'days_ago'=>200, 'duration'=>30],
            ['client_idx'=>1, 'name'=>'Mobile App Toko Mawar',                   'value'=>45_000_000, 'dp'=>15_000_000, 'status'=>'in_progress', 'progress'=>40,  'days_ago'=>30,  'duration'=>75],
            ['client_idx'=>2, 'name'=>'Rebranding KreativTech',                  'value'=>18_000_000, 'dp'=>9_000_000,  'status'=>'revision',    'progress'=>85,  'days_ago'=>40,  'duration'=>45],
            ['client_idx'=>2, 'name'=>'Landing Page Campaign Q4',                'value'=>8_500_000,  'dp'=>0,          'status'=>'pending',     'progress'=>0,   'days_ago'=>5,   'duration'=>14],
            ['client_idx'=>3, 'name'=>'Website Klinik Bidan Maya',               'value'=>12_000_000, 'dp'=>6_000_000,  'status'=>'completed',   'progress'=>100, 'days_ago'=>90,  'duration'=>30],
            ['client_idx'=>4, 'name'=>'Sistem Manajemen Proyek CV Jaya',         'value'=>55_000_000, 'dp'=>27_500_000, 'status'=>'in_progress', 'progress'=>30,  'days_ago'=>20,  'duration'=>60],
            ['client_idx'=>4, 'name'=>'Maintenance Website CV Jaya 2026',        'value'=>15_000_000, 'dp'=>0,          'status'=>'cancelled',   'progress'=>10,  'days_ago'=>60,  'duration'=>365],
            ['client_idx'=>8, 'name'=>'Portal SiapBelajar Disdik Banten',        'value'=>180_000_000,'dp'=>90_000_000, 'status'=>'in_progress', 'progress'=>55,  'days_ago'=>50,  'duration'=>120],
            ['client_idx'=>9, 'name'=>'E-Commerce Batik Rina',                   'value'=>32_000_000, 'dp'=>16_000_000, 'status'=>'completed',   'progress'=>100, 'days_ago'=>150, 'duration'=>45],
            ['client_idx'=>9, 'name'=>'Branding Ulang Batik Rina',               'value'=>9_500_000,  'dp'=>4_500_000,  'status'=>'revision',    'progress'=>90,  'days_ago'=>25,  'duration'=>21],
            // prospect clients
            ['client_idx'=>6, 'name'=>'Sistem Inventory PT Cahaya',              'value'=>65_000_000, 'dp'=>0,          'status'=>'pending',     'progress'=>0,   'days_ago'=>3,   'duration'=>90],
            ['client_idx'=>7, 'name'=>'Marketplace Bukulapak v2',                'value'=>250_000_000,'dp'=>0,          'status'=>'pending',     'progress'=>0,   'days_ago'=>7,   'duration'=>180],
            // inactive
            ['client_idx'=>5, 'name'=>'Website Kafe Dewi (Lama)',                'value'=>10_000_000, 'dp'=>5_000_000,  'status'=>'completed',   'progress'=>100, 'days_ago'=>365, 'duration'=>30],
        ];

        $projectIds = [];
        foreach ($projectsData as $i => $pd) {
            $startDate = now()->subDays($pd['days_ago']);
            $deadline  = (clone $startDate)->addDays($pd['duration']);
            $completed = $pd['status'] === 'completed' ? (clone $deadline)->subDays(rand(1, 5)) : null;

            $project = Project::updateOrCreate(
                ['project_code' => 'PRJ-2026-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT)],
                [
                    'name'           => $pd['name'],
                    'description'    => 'Pengembangan ' . $pd['name'] . ' untuk klien.',
                    'scope_of_work'  => "Lingkup pekerjaan meliputi:\n- Analisis kebutuhan\n- Desain UI/UX\n- Pengembangan sistem\n- Testing & deployment\n- Dokumentasi & training",
                    'client_id'      => $clientIds[$pd['client_idx']],
                    'value'          => $pd['value'],
                    'dp_amount'      => $pd['dp'],
                    'status'         => $pd['status'],
                    'start_date'     => $startDate->toDateString(),
                    'deadline'       => $deadline->toDateString(),
                    'completed_date' => $completed?->toDateString(),
                    'progress'       => $pd['progress'],
                    'notes'          => 'Catatan proyek: ' . $pd['name'],
                    'created_by'     => $admin->id,
                ]
            );
            $projectIds[] = $project->id;
        }

        // ============================================================
        // 6. INVOICES (18 invoice dengan variasi semua status)
        // ============================================================
        // status: draft, sent, dp_paid, partial, paid, overdue, cancelled
        $invoiceData = [
            // PAID (lunas)
            ['proj_idx'=>0,  'status'=>'paid',     'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>100, 'days_ago'=>110, 'due_in'=>14],
            ['proj_idx'=>2,  'status'=>'paid',     'tax'=>0,  'discount'=>500_000,  'dp_paid_pct'=>100, 'days_ago'=>180, 'due_in'=>14],
            ['proj_idx'=>6,  'status'=>'paid',     'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>100, 'days_ago'=>80,  'due_in'=>14],
            ['proj_idx'=>10, 'status'=>'paid',     'tax'=>11, 'discount'=>1_000_000,'dp_paid_pct'=>100, 'days_ago'=>140, 'due_in'=>14],
            ['proj_idx'=>14, 'status'=>'paid',     'tax'=>0,  'discount'=>0,        'dp_paid_pct'=>100, 'days_ago'=>355, 'due_in'=>14],

            // DP_PAID (DP sudah dibayar, sisa belum)
            ['proj_idx'=>1,  'status'=>'dp_paid',  'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>50,  'days_ago'=>40,  'due_in'=>30],
            ['proj_idx'=>3,  'status'=>'dp_paid',  'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>33,  'days_ago'=>25,  'due_in'=>30],
            ['proj_idx'=>9,  'status'=>'dp_paid',  'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>50,  'days_ago'=>45,  'due_in'=>45],

            // PARTIAL (bayar sebagian besar)
            ['proj_idx'=>7,  'status'=>'partial',  'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>70,  'days_ago'=>15,  'due_in'=>14],

            // SENT (terkirim, belum dibayar)
            ['proj_idx'=>4,  'status'=>'sent',     'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>5,   'due_in'=>14],
            ['proj_idx'=>11, 'status'=>'sent',     'tax'=>0,  'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>3,   'due_in'=>14],

            // DRAFT
            ['proj_idx'=>5,  'status'=>'draft',    'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>2,   'due_in'=>14],
            ['proj_idx'=>12, 'status'=>'draft',    'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>1,   'due_in'=>30],

            // OVERDUE (lewat tenggat)
            ['proj_idx'=>4,  'status'=>'overdue',  'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>40,  'due_in'=>14],
            ['proj_idx'=>1,  'status'=>'overdue',  'tax'=>11, 'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>50,  'due_in'=>14],

            // CANCELLED
            ['proj_idx'=>8,  'status'=>'cancelled','tax'=>0,  'discount'=>0,        'dp_paid_pct'=>0,   'days_ago'=>55,  'due_in'=>14],
        ];

        $invoiceIds = [];
        foreach ($invoiceData as $i => $iv) {
            $project    = Project::find($projectIds[$iv['proj_idx']]);
            $issueDate  = now()->subDays($iv['days_ago']);
            $dueDate    = (clone $issueDate)->addDays($iv['due_in']);
            $subtotal   = (float) $project->value;
            $taxAmount  = $subtotal * $iv['tax'] / 100;
            $total      = $subtotal + $taxAmount - $iv['discount'];
            $dpPaid     = $total * $iv['dp_paid_pct'] / 100;
            $remaining  = $total - $dpPaid;
            $paidDate   = $iv['status'] === 'paid' ? (clone $dueDate)->subDays(rand(0, 5)) : null;

            $invoice = Invoice::updateOrCreate(
                ['invoice_number' => 'INV-' . $issueDate->format('Ym') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT)],
                [
                    'client_id'   => $project->client_id,
                    'project_id'  => $project->id,
                    'issue_date'  => $issueDate->toDateString(),
                    'due_date'    => $dueDate->toDateString(),
                    'subtotal'    => $subtotal,
                    'tax_percent' => $iv['tax'],
                    'tax_amount'  => $taxAmount,
                    'discount'    => $iv['discount'],
                    'total'       => $total,
                    'dp_paid'     => $dpPaid,
                    'remaining'   => $remaining,
                    'status'      => $iv['status'],
                    'notes'       => $iv['status'] === 'overdue' ? 'Sudah dikirim reminder 2x.' : null,
                    'paid_date'   => $paidDate?->toDateString(),
                    'created_by'  => $admin->id,
                ]
            );

            // Items (1-3 items per invoice biar realistis)
            $invoice->items()->delete();
            $itemCount = rand(1, 3);
            $itemsTotal = 0;
            for ($j = 1; $j <= $itemCount; $j++) {
                $qty   = $j === 1 ? 1 : rand(1, 3);
                $price = $j === 1 ? $subtotal / 1 : rand(500_000, 5_000_000);
                if ($itemCount > 1 && $j === 1) {
                    $price = ($subtotal * 0.7); // item utama 70%
                }
                $lineTotal = $qty * $price;
                $itemsTotal += $lineTotal;
                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'description' => $j === 1 ? $project->name : 'Tambahan: ' . ['Konsultasi','Maintenance bulanan','Training tim'][rand(0,2)],
                    'quantity'    => $qty,
                    'unit'        => $j === 1 ? 'paket' : ['jam','sesi','bulan'][rand(0,2)],
                    'price'       => $price,
                    'total'       => $lineTotal,
                ]);
            }
            // Adjust supaya match dengan subtotal di header (kalau gak nyambung)
            // Untuk simplicity, kita biarkan sedikit beda — header tetap pakai value project
            $invoiceIds[] = $invoice->id;
        }

        // ============================================================
        // 7. SPK (10 SPK dengan variasi status)
        // ============================================================
        $spkData = [
            ['proj_idx'=>0,  'status'=>'completed', 'days_ago'=>118],
            ['proj_idx'=>1,  'status'=>'active',    'days_ago'=>43],
            ['proj_idx'=>2,  'status'=>'completed', 'days_ago'=>198],
            ['proj_idx'=>3,  'status'=>'active',    'days_ago'=>28],
            ['proj_idx'=>4,  'status'=>'signed',    'days_ago'=>38],
            ['proj_idx'=>6,  'status'=>'completed', 'days_ago'=>88],
            ['proj_idx'=>7,  'status'=>'active',    'days_ago'=>18],
            ['proj_idx'=>9,  'status'=>'active',    'days_ago'=>48],
            ['proj_idx'=>5,  'status'=>'sent',      'days_ago'=>4],
            ['proj_idx'=>13, 'status'=>'draft',     'days_ago'=>6],
        ];

        foreach ($spkData as $i => $sd) {
            $project = Project::with('client')->find($projectIds[$sd['proj_idx']]);
            $spkDate = now()->subDays($sd['days_ago']);

            Spk::updateOrCreate(
                ['spk_number' => 'SPK-2026-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT)],
                [
                    'client_id'           => $project->client_id,
                    'project_id'          => $project->id,
                    'spk_date'            => $spkDate->toDateString(),
                    'start_date'          => $project->start_date,
                    'end_date'            => $project->deadline,
                    'client_name'         => $project->client->name,
                    'client_nik'          => $project->client->nik,
                    'client_address'      => $project->client->address,
                    'client_phone'        => $project->client->phone,
                    'project_name'        => $project->name,
                    'project_value'       => $project->value,
                    'project_description' => 'Pengembangan ' . $project->name . ' untuk ' . $project->client->company_name,
                    'deliverables'        => "<ul><li>Halaman utama responsif</li><li>Sistem CRUD lengkap</li><li>Dashboard admin</li><li>Sistem login & otorisasi</li><li>Deployment ke server</li><li>Dokumentasi & training</li></ul>",
                    'terms_conditions'    => 'Estimasi pengerjaan ' . rand(30, 90) . ' hari kerja terhitung sejak DP diterima.',
                    'payment_terms'       => 'DP 50% saat penandatanganan SPK. Pelunasan 50% saat selesai.',
                    'signed_by_company'   => 'Admin CRMKita',
                    'company_signed_date' => $sd['status'] !== 'draft' ? $spkDate->toDateString() : null,
                    'client_signed_date'  => in_array($sd['status'], ['signed','active','completed']) ? $spkDate->copy()->addDays(2)->toDateString() : null,
                    'status'              => $sd['status'],
                    'created_by'          => $admin->id,
                ]
            );
        }

        // ============================================================
        // 8. NOTES (15 catatan, mix pinned/unpinned, warna beragam)
        // ============================================================
        $colors = ['#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#a855f7', '#06b6d4', '#ec4899'];
        $notesData = [
            ['title'=>'⭐ Follow-up klien Disdik Banten',   'pinned'=>true,  'user'=>$admin->id,   'client_idx'=>8, 'project_idx'=>9],
            ['title'=>'⭐ Meeting weekly tim development',   'pinned'=>true,  'user'=>$admin->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'⭐ Reminder invoice overdue',         'pinned'=>true,  'user'=>$admin->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Ide fitur baru: notifikasi WA',      'pinned'=>false, 'user'=>$admin->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Brief revisi Toko Mawar mobile',     'pinned'=>false, 'user'=>$admin->id,   'client_idx'=>1, 'project_idx'=>3],
            ['title'=>'Catatan meeting CV Jaya',            'pinned'=>false, 'user'=>$admin->id,   'client_idx'=>4, 'project_idx'=>7],
            ['title'=>'Daftar tools yang perlu di-update',  'pinned'=>false, 'user'=>$admin->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Feedback klien KreativTech',         'pinned'=>true,  'user'=>$staff->id,   'client_idx'=>2, 'project_idx'=>4],
            ['title'=>'Action items: deploy server baru',   'pinned'=>false, 'user'=>$staff->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Reminder: bayar tagihan hosting',    'pinned'=>true,  'user'=>$staff->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Prospek baru PT Cahaya',             'pinned'=>true,  'user'=>$sales->id,   'client_idx'=>6, 'project_idx'=>12],
            ['title'=>'Negosiasi harga Bukulapak v2',       'pinned'=>true,  'user'=>$sales->id,   'client_idx'=>7, 'project_idx'=>13],
            ['title'=>'List leads dari LinkedIn',           'pinned'=>false, 'user'=>$sales->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Strategi closing Q1 2026',           'pinned'=>false, 'user'=>$sales->id,   'client_idx'=>null, 'project_idx'=>null],
            ['title'=>'Ide marketing: campaign event',      'pinned'=>false, 'user'=>$sales->id,   'client_idx'=>null, 'project_idx'=>null],
        ];

        foreach ($notesData as $i => $nd) {
            Note::updateOrCreate(
                ['title' => $nd['title'], 'created_by' => $nd['user']],
                [
                    'content'    => "<p>Ini adalah konten catatan untuk: <strong>{$nd['title']}</strong></p><p>Detail penting yang perlu di-follow up segera. Bisa di-edit kapan saja.</p><ul><li>Action point 1</li><li>Action point 2</li><li>Action point 3</li></ul>",
                    'color'      => $colors[$i % count($colors)],
                    'is_pinned'  => $nd['pinned'],
                    'client_id'  => $nd['client_idx'] !== null ? $clientIds[$nd['client_idx']] : null,
                    'project_id' => $nd['project_idx'] !== null ? $projectIds[$nd['project_idx']] : null,
                    'created_by' => $nd['user'],
                ]
            );
        }

        // ============================================================
        // 9. ACTIVITIES (log dummy)
        // ============================================================
        $activityTypes = [
            ['type'=>'client_created',   'title'=>'Klien baru ditambahkan'],
            ['type'=>'project_created',  'title'=>'Projek baru dibuat'],
            ['type'=>'invoice_created',  'title'=>'Invoice baru dibuat'],
            ['type'=>'invoice_paid',     'title'=>'Invoice telah dilunasi'],
            ['type'=>'spk_created',      'title'=>'SPK baru dibuat'],
            ['type'=>'spk_signed',       'title'=>'SPK ditandatangani'],
            ['type'=>'project_completed','title'=>'Projek selesai'],
        ];
        for ($i = 0; $i < 25; $i++) {
            $a = $activityTypes[array_rand($activityTypes)];
            Activity::create([
                'user_id'     => collect([$admin->id, $staff->id, $sales->id])->random(),
                'type'        => $a['type'],
                'title'       => $a['title'],
                'description' => 'Aktivitas otomatis dari sistem',
                'created_at'  => now()->subDays(rand(0, 30))->subHours(rand(0, 23)),
                'updated_at'  => now()->subDays(rand(0, 30))->subHours(rand(0, 23)),
            ]);
        }

        // ============================================================
        // 10. CONTACT MESSAGES (5 pesan dummy)
        // ============================================================
        $contactsData = [
            ['name'=>'Ahmad Fauzi',     'email'=>'ahmad@gmail.com',    'phone'=>'081234560001', 'subject'=>'Tertarik dengan CRMKita',     'is_read'=>false],
            ['name'=>'Siska Wulandari', 'email'=>'siska@yahoo.com',    'phone'=>'081234560002', 'subject'=>'Pertanyaan harga & paket',    'is_read'=>true],
            ['name'=>'Bayu Pratama',    'email'=>'bayu@hotmail.com',   'phone'=>'081234560003', 'subject'=>'Bisa custom fitur?',          'is_read'=>false],
            ['name'=>'Nadia Putri',     'email'=>'nadia@outlook.com',  'phone'=>'081234560004', 'subject'=>'Demo aplikasi',               'is_read'=>true],
            ['name'=>'Eko Saputra',     'email'=>'eko@gmail.com',      'phone'=>'081234560005', 'subject'=>'Kerjasama partner',           'is_read'=>false],
        ];
        foreach ($contactsData as $cd) {
            ContactMessage::updateOrCreate(
                ['email' => $cd['email'], 'subject' => $cd['subject']],
                array_merge($cd, [
                    'message' => 'Halo, saya tertarik dengan layanan CRMKita. Mohon info lebih lanjut. Terima kasih.',
                ])
            );
        }

        $this->command->info('✅ Seeder selesai!');
        $this->command->info('📊 Data dummy: 4 user, 10 klien, 15 projek, 16 invoice, 10 SPK, 15 catatan, 7 metode bayar.');
        $this->command->info('🔑 Login: admin@crmkita.com / admin123 (superadmin)');
        $this->command->info('🔑 Atau:  staff@crmkita.com / staff123');
        $this->command->info('🔑 Atau:  sales@crmkita.com / sales123');
    }
}
