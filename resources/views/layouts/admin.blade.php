<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CRMKita</title>
    <meta name="description" content="CRMKita - Sistem Manajemen Klien Profesional">
    <meta name="theme-color" content="#1e3a5f">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    {{-- CKEditor 5 Classic Plus (custom build dengan SimpleUploadAdapter, Image, ImageResize, dan lebih banyak fitur) --}}
    <script src="https://cdn.jsdelivr.net/npm/ckeditor5-classic-plus@41.3.0/build/ckeditor.js"></script>

    @php
        $pref = auth()->user()?->preference;
        $primaryColor = $pref?->primary_color ?? '#1e3a5f';
        $accentColor  = $pref?->accent_color  ?? '#3b82f6';
        $sidebarColor = $pref?->sidebar_color ?? '#0f2744';
    @endphp

    <style>
        :root {
            --primary: {{ $primaryColor }};
            --accent:  {{ $accentColor }};
            --sidebar: {{ $sidebarColor }};
            --font-base: 'Plus Jakarta Sans', sans-serif;
        }

        * { box-sizing: border-box; }
        body { font-family: var(--font-base); background: #f0f4f8; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 260px;
            background: var(--sidebar);
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column;
            z-index: 50; transition: transform 0.3s ease;
        }
        .sidebar-logo {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-logo img { width: 36px; height: 36px; border-radius: 8px; }
        .sidebar-logo-text { font-weight: 800; font-size: 18px; color: #fff; letter-spacing: -0.3px; }
        .sidebar-logo-sub { font-size: 10px; color: rgba(255,255,255,0.4); font-weight: 400; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-title {
            font-size: 10px; font-weight: 700; letter-spacing: 1px;
            color: rgba(255,255,255,0.35); padding: 16px 8px 6px;
            text-transform: uppercase;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            color: rgba(255,255,255,0.65); font-size: 14px; font-weight: 500;
            text-decoration: none; margin-bottom: 2px;
            transition: all 0.2s ease; cursor: pointer;
        }
        .nav-item:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-item.active {
            background: var(--accent); color: #fff;
            box-shadow: 0 4px 12px rgba(59,130,246,0.35);
        }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .nav-badge {
            margin-left: auto; background: rgba(255,255,255,0.2);
            font-size: 10px; font-weight: 700; padding: 2px 7px;
            border-radius: 20px; color: #fff;
        }
        .nav-item.active .nav-badge { background: rgba(255,255,255,0.3); }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            background: rgba(255,255,255,0.07);
        }
        .sidebar-user img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .sidebar-user-name { font-size: 13px; font-weight: 600; color: #fff; }
        .sidebar-user-role { font-size: 11px; color: rgba(255,255,255,0.4); }

        /* ── MAIN CONTENT ── */
        .main-wrapper { margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            background: #fff; height: 64px; padding: 0 28px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #e8edf3;
            position: sticky; top: 0; z-index: 40;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .topbar-title { font-size: 18px; font-weight: 700; color: #0f172a; }
        .topbar-breadcrumb { font-size: 12px; color: #94a3b8; margin-top: 2px; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .topbar-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; cursor: pointer; }
        .page-content { padding: 28px; flex: 1; }

        /* ── CARDS ── */
        .card {
            background: #fff; border-radius: 16px;
            border: 1px solid #e8edf3;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .card-header {
            padding: 20px 24px 0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 15px; font-weight: 700; color: #0f172a; }
        .card-body { padding: 20px 24px; }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #fff; border-radius: 16px;
            border: 1px solid #e8edf3;
            padding: 22px 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            position: relative; overflow: hidden;
        }
        .stat-card-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 14px;
        }
        .stat-card-value { font-size: 28px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; }
        .stat-card-label { font-size: 13px; color: #64748b; font-weight: 500; margin-top: 4px; }
        .stat-card-change { font-size: 12px; font-weight: 600; margin-top: 8px; }
        .stat-card-change.up { color: #10b981; }
        .stat-card-change.neutral { color: #64748b; }

        /* ── FORMS ── */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 6px;
        }
        .form-label .required { color: #ef4444; margin-left: 3px; }
        .form-input {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #d1d5db; border-radius: 10px;
            font-size: 14px; font-family: var(--font-base);
            color: #0f172a; background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }
        .form-input::placeholder { color: #9ca3af; }
        .form-input.error { border-color: #ef4444; }
        .form-select {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #d1d5db; border-radius: 10px;
            font-size: 14px; font-family: var(--font-base);
            color: #0f172a; background: #fff;
            outline: none; cursor: pointer;
            transition: border-color 0.2s;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 36px;
        }
        .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .form-textarea {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #d1d5db; border-radius: 10px;
            font-size: 14px; font-family: var(--font-base);
            color: #0f172a; resize: vertical; min-height: 100px;
            outline: none; transition: border-color 0.2s;
        }
        .form-textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .form-error { font-size: 12px; color: #ef4444; margin-top: 4px; }
        .form-hint { font-size: 12px; color: #94a3b8; margin-top: 4px; }

        /* Checkbox & Radio */
        .form-check { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; cursor: pointer; }
        .form-check-input {
            width: 17px; height: 17px;
            border: 2px solid #d1d5db; border-radius: 4px;
            cursor: pointer; accent-color: var(--accent);
            flex-shrink: 0;
        }
        .form-radio-input {
            width: 17px; height: 17px;
            border: 2px solid #d1d5db; border-radius: 50%;
            cursor: pointer; accent-color: var(--accent);
            flex-shrink: 0;
        }
        .form-check-label { font-size: 14px; color: #374151; cursor: pointer; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; border-radius: 10px;
            font-size: 14px; font-weight: 600; cursor: pointer;
            border: none; text-decoration: none;
            transition: all 0.2s ease; font-family: var(--font-base);
            white-space: nowrap;
        }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .btn-primary {
            background: var(--accent); color: #fff;
            box-shadow: 0 4px 12px rgba(59,130,246,0.3);
        }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-secondary {
            background: #f1f5f9; color: #374151;
            border: 1.5px solid #e2e8f0;
        }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-danger { background: #ef4444; color: #fff; box-shadow: 0 4px 12px rgba(239,68,68,0.3); }
        .btn-danger:hover { opacity: 0.9; }
        .btn-success { background: #10b981; color: #fff; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .btn-success:hover { opacity: 0.9; }
        .btn-warning { background: #f59e0b; color: #fff; }
        .btn-warning:hover { opacity: 0.9; }
        .btn-ghost { background: transparent; color: #64748b; }
        .btn-ghost:hover { background: #f1f5f9; color: #0f172a; }
        .btn-sm { padding: 7px 14px; font-size: 13px; }
        .btn-xs { padding: 5px 10px; font-size: 12px; border-radius: 7px; }
        .btn-icon { padding: 9px; }

        /* ── BADGES ── */
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-active, .badge-green { background: #dcfce7; color: #166534; }
        .badge-inactive, .badge-gray { background: #f1f5f9; color: #475569; }
        .badge-prospect, .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-purple { background: #f3e8ff; color: #7e22ce; }
        .badge-orange { background: #ffedd5; color: #9a3412; }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            padding: 12px 16px; text-align: left;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.5px; color: #64748b;
            border-bottom: 1.5px solid #e8edf3;
            background: #f8fafc;
        }
        .data-table td {
            padding: 14px 16px; font-size: 14px; color: #374151;
            border-bottom: 1px solid #f1f5f9;
        }
        .data-table tr:hover td { background: #f8fafc; }
        .data-table tr:last-child td { border-bottom: none; }

        /* ── ALERTS ── */
        .alert { padding: 14px 18px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; display: flex; align-items: flex-start; gap: 10px; }
        .alert-success { background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; }
        .alert-error   { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; }
        .alert-warning { background: #fef9c3; border: 1px solid #fef08a; color: #854d0e; }
        .alert-info    { background: #dbeafe; border: 1px solid #bfdbfe; color: #1e40af; }

        /* ── MOBILE OVERLAY ── */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 49; }

        /* ── PROGRESS BAR ── */
        .progress-bar { height: 6px; background: #e8edf3; border-radius: 3px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 3px; background: var(--accent); transition: width 0.5s ease; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .main-wrapper { margin-left: 0; }
            .page-content { padding: 16px; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('styles')
    <style>
        /* CKEditor override - match app theme */
        .ck-editor__editable { min-height: 140px !important; font-family: var(--font-base) !important; font-size: 14px !important; }
        .ck.ck-toolbar { border-radius: 10px 10px 0 0 !important; background: #f8fafc !important; border-color: #d1d5db !important; }
        .ck.ck-editor__editable_type_classic { border-radius: 0 0 10px 10px !important; border-color: #d1d5db !important; }
        .ck.ck-editor__editable_type_classic:focus { border-color: var(--accent) !important; box-shadow: 0 0 0 3px rgba(59,130,246,0.12) !important; }

        /* Rupiah input wrapper */
        .rupiah-wrap { position: relative; }
        .rupiah-wrap .rupiah-prefix {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            font-size: 13px; font-weight: 600; color: #64748b; pointer-events: none; z-index: 1;
        }
        .rupiah-wrap input { padding-left: 40px !important; }
        .rupiah-display {
            width: 100%; padding: 10px 14px 10px 40px;
            border: 1.5px solid #d1d5db; border-radius: 10px;
            font-size: 14px; font-family: var(--font-base); color: #0f172a;
            background: #fff; transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .rupiah-display:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
    </style>
</head>
<body class="h-full">
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.svg') }}" alt="CRMKita Logo">
            <div>
                <div class="sidebar-logo-text">CRMKita</div>
                <div class="sidebar-logo-sub">Client Management</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-title">Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-4a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"/></svg>
                Dashboard
            </a>

            <div class="nav-section-title">Data Master</div>

            <a href="{{ route('admin.clients.index') }}" class="nav-item {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Data Klien
            </a>

            <a href="{{ route('admin.projects.index') }}" class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                Data Projek
            </a>

            <div class="nav-section-title">Keuangan & Dokumen</div>

            <a href="{{ route('admin.invoices.index') }}" class="nav-item {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Invoice
            </a>

            <a href="{{ route('admin.spk.index') }}" class="nav-item {{ request()->routeIs('admin.spk.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                Kelola SPK
            </a>

            <a href="{{ route('admin.notes.index') }}" class="nav-item {{ request()->routeIs('admin.notes.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Catatan
            </a>

            <a href="{{ route('admin.payment-methods.index') }}" class="nav-item {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Metode Pembayaran
            </a>

            <div class="nav-section-title">Akun & Pengaturan</div>

            <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Profil Saya
            </a>

            <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>

            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.accounts.index') }}" class="nav-item {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Kelola Akun
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                <div style="flex:1; overflow:hidden;">
                    <div class="sidebar-user-name" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="sidebar-user-role">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <button onclick="confirmLogout()" title="Logout" style="background:rgba(255,255,255,0.1); border:none; border-radius:8px; padding:7px; cursor:pointer; color:rgba(255,255,255,0.6); display:flex; align-items:center;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </div>
        </div>
    </aside>

    <!-- Hidden logout form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
        @csrf
    </form>

    <!-- MAIN WRAPPER -->
    <div class="main-wrapper">
        <!-- TOPBAR -->
        <header class="topbar">
            <div style="display:flex; align-items:center; gap:14px;">
                <button onclick="toggleSidebar()" style="display:none; background:none; border:none; cursor:pointer; padding:4px;" id="mobileMenuBtn">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#374151"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                    <div class="topbar-breadcrumb">@yield('breadcrumb', 'CRMKita &rsaquo; Dashboard')</div>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('admin.notes.index') }}" title="Catatan" style="background:#f1f5f9; border:none; border-radius:9px; padding:8px; cursor:pointer; display:flex; align-items:center; color:#64748b; text-decoration:none;">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <a href="{{ route('admin.profile') }}">
                    <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="topbar-avatar" style="border:2px solid #e2e8f0;">
                </a>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="page-content">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <strong>Ada kesalahan:</strong>
                        <ul style="margin-top:4px; padding-left:16px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Sidebar mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }

        // Show mobile menu btn on small screens
        function checkScreen() {
            const btn = document.getElementById('mobileMenuBtn');
            if (window.innerWidth <= 768) btn.style.display = 'block';
            else btn.style.display = 'none';
        }
        checkScreen();
        window.addEventListener('resize', checkScreen);

        // Logout confirm
        function confirmLogout() {
            Swal.fire({
                title: 'Keluar dari CRMKita?',
                text: 'Sesi Anda akan diakhiri.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                borderRadius: '16px',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        // Global confirm delete
        function confirmDelete(formId, itemName) {
            Swal.fire({
                title: 'Hapus Data?',
                text: `"${itemName}" akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Flatpickr date init (autocomplete OFF biar bersih)
        document.querySelectorAll('.datepicker').forEach(el => {
            el.setAttribute('autocomplete', 'off');
            flatpickr(el, { locale: 'id', dateFormat: 'Y-m-d', allowInput: true });
        });

        // SweetAlert flash
        @if(session('success'))
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3000 });
        @endif

        // ── CKEDITOR GLOBAL INIT ─────────────────────────────────────
        // Fungsi global untuk init CKEditor dengan konfigurasi lengkap
        // SUPPORT: copy-paste from Word/browser, paste image, upload image to server
        window.initCKEditor = function(selector, options = {}) {
            const elements = typeof selector === 'string'
                ? document.querySelectorAll(selector)
                : [selector];

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const uploadUrl = "{{ route('admin.ckeditor.upload') }}";

            elements.forEach(el => {
                if (!el || el._ckEditorInstance) return;
                ClassicEditor.create(el, {
                    // Image upload: kirim file ke server endpoint /admin/ckeditor/upload
                    simpleUpload: {
                        uploadUrl: uploadUrl,
                        withCredentials: true,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    },
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'bulletedList', 'numberedList', 'blockQuote', '|',
                            'link', 'imageUpload', 'insertTable', '|',
                            'undo', 'redo',
                        ]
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
                        contentToolbar: ['tableColumn','tableRow','mergeTableCells']
                    },
                    // Aktifkan clipboard paste (copy-paste dari Word/browser, termasuk gambar)
                    htmlSupport: {
                        allow: [{ name: /.*/, attributes: true, classes: true, styles: true }]
                    },
                    placeholder: options.placeholder || 'Tulis konten di sini... (paste gambar atau klik tombol gambar untuk upload)',
                    ...options,
                }).then(editor => {
                    // Simpan instance editor ke element supaya bisa diakses
                    el._ckEditorInstance = editor;

                    // Patch: pastikan nama input ter-update saat form submit
                    const form = el.closest('form');
                    if (form) {
                        form.addEventListener('submit', () => {
                            el.value = editor.getData();
                        });
                    }

                    // Listener error upload — kasih feedback ke user via Swal
                    editor.plugins.get('FileRepository').on('change:uploaded', (evt, name, value, oldValue) => {
                        // optional: bisa tampilkan progress di sini
                    });
                }).catch(err => {
                    console.error('CKEditor init error:', err);
                });
            });
        };

        // Auto-init semua textarea.ckeditor yang ada di halaman
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('textarea.ckeditor').forEach(el => {
                window.initCKEditor(el);
            });
        });

        // ── RUPIAH FORMATTER ─────────────────────────────────────────
        window.formatRupiah = function(angka) {
            if (!angka && angka !== 0) return '';
            return new Intl.NumberFormat('id-ID').format(Math.round(angka));
        };

        window.parseRupiah = function(str) {
            if (!str) return 0;
            return parseFloat(String(str).replace(/\./g, '').replace(',', '.')) || 0;
        };

        // Terapkan ke semua input.rupiah-input
        // Input dengan class ini akan menampilkan format titik ribuan
        // tapi hidden input di bawahnya menyimpan nilai numerik
        function initRupiahInputs() {
            document.querySelectorAll('input.rupiah-input').forEach(input => {
                if (input._rupiahInit) return;
                input._rupiahInit = true;

                // Format awal
                const raw = input.value.replace(/\D/g, '');
                if (raw) input.value = formatRupiah(raw);

                input.addEventListener('input', function() {
                    const pos = this.selectionStart;
                    const before = this.value.length;
                    const raw = this.value.replace(/\./g, '').replace(/[^0-9]/g, '');
                    this.value = raw ? formatRupiah(raw) : '';
                    const diff = this.value.length - before;
                    this.setSelectionRange(pos + diff, pos + diff);

                    // Update hidden sibling
                    const hiddenName = this.dataset.hiddenFor;
                    if (hiddenName) {
                        const hidden = this.closest('form, div')?.querySelector(`input[name="${hiddenName}"]`);
                        if (hidden) hidden.value = raw;
                    } else if (this.dataset.target) {
                        const target = document.getElementById(this.dataset.target);
                        if (target) target.value = raw;
                    }
                });

                // Patch form submit: pastikan value = angka, bukan format
                const form = input.closest('form');
                if (form && !form._rupiahPatched) {
                    form._rupiahPatched = true;
                    form.addEventListener('submit', function() {
                        form.querySelectorAll('input.rupiah-input').forEach(rInput => {
                            const raw = rInput.value.replace(/\./g, '').replace(/[^0-9]/g, '');
                            // Jika tidak punya hidden input, langsung pakai raw value
                            if (!rInput.dataset.hiddenFor && !rInput.dataset.target) {
                                rInput.value = raw;
                            }
                        });
                    });
                }
            });
        }

        // Run on load dan setelah DOMContentLoaded
        initRupiahInputs();
        document.addEventListener('DOMContentLoaded', initRupiahInputs);
    </script>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- QUICK ADD FLOATING BUTTON (kanan-bawah) --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div id="quickAddWrapper" style="position:fixed; bottom:30px; right:30px; z-index:60;">
        {{-- Menu (tersembunyi by default) --}}
        <div id="quickAddMenu" style="display:none; position:absolute; bottom:74px; right:0; background:#fff; border-radius:14px; box-shadow:0 12px 40px rgba(15,39,68,0.18); padding:10px; min-width:240px; border:1px solid #e2e8f0;">
            <div style="font-size:11px; font-weight:700; color:#94a3b8; padding:8px 12px 6px; letter-spacing:1px; text-transform:uppercase;">Tambah Cepat</div>
            <a href="{{ route('admin.clients.create') }}" class="quick-add-item" style="display:flex; align-items:center; gap:12px; padding:11px 12px; border-radius:9px; color:#0f172a; text-decoration:none; font-size:14px; font-weight:500; transition:background 0.15s;">
                <span style="width:34px; height:34px; background:#dbeafe; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:18px;">👥</span>
                Klien Baru
            </a>
            <a href="{{ route('admin.projects.create') }}" class="quick-add-item" style="display:flex; align-items:center; gap:12px; padding:11px 12px; border-radius:9px; color:#0f172a; text-decoration:none; font-size:14px; font-weight:500; transition:background 0.15s;">
                <span style="width:34px; height:34px; background:#dcfce7; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:18px;">📁</span>
                Projek Baru
            </a>
            <a href="{{ route('admin.invoices.create') }}" class="quick-add-item" style="display:flex; align-items:center; gap:12px; padding:11px 12px; border-radius:9px; color:#0f172a; text-decoration:none; font-size:14px; font-weight:500; transition:background 0.15s;">
                <span style="width:34px; height:34px; background:#fef9c3; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:18px;">🧾</span>
                Invoice Baru
            </a>
            <a href="{{ route('admin.spk.create') }}" class="quick-add-item" style="display:flex; align-items:center; gap:12px; padding:11px 12px; border-radius:9px; color:#0f172a; text-decoration:none; font-size:14px; font-weight:500; transition:background 0.15s;">
                <span style="width:34px; height:34px; background:#fce7f3; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:18px;">📜</span>
                SPK Baru
            </a>
            <a href="{{ route('admin.notes.index') }}" class="quick-add-item" style="display:flex; align-items:center; gap:12px; padding:11px 12px; border-radius:9px; color:#0f172a; text-decoration:none; font-size:14px; font-weight:500; transition:background 0.15s;">
                <span style="width:34px; height:34px; background:#f3e8ff; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:18px;">📝</span>
                Catatan Baru
            </a>
        </div>

        {{-- FAB Button --}}
        <button id="quickAddBtn" type="button" onclick="toggleQuickAdd()" title="Tambah cepat" style="width:60px; height:60px; border-radius:50%; background:var(--accent); color:#fff; border:none; cursor:pointer; box-shadow:0 8px 24px rgba(59,130,246,0.4); display:flex; align-items:center; justify-content:center; transition:transform 0.2s ease;">
            <svg id="quickAddIcon" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="transition:transform 0.3s ease;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
        </button>
    </div>

    <style>
        .quick-add-item:hover { background:#f1f5f9 !important; }
        #quickAddBtn:hover { transform:scale(1.08); }
        #quickAddBtn.open #quickAddIcon { transform:rotate(135deg); }
        @media (max-width: 640px) {
            #quickAddWrapper { bottom:20px; right:20px; }
        }
    </style>

    <script>
        function toggleQuickAdd() {
            const menu = document.getElementById('quickAddMenu');
            const btn  = document.getElementById('quickAddBtn');
            const isOpen = menu.style.display === 'block';
            menu.style.display = isOpen ? 'none' : 'block';
            btn.classList.toggle('open', !isOpen);
        }
        // Close kalau klik di luar
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('quickAddWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                document.getElementById('quickAddMenu').style.display = 'none';
                document.getElementById('quickAddBtn').classList.remove('open');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
