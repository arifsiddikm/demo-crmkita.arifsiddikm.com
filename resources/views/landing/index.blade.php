<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRMKita — Sistem Manajemen Klien Profesional</title>
    <meta name="description" content="CRMKita adalah solusi CRM modern untuk mengelola klien, projek, invoice, dan dokumen bisnis Anda dengan mudah dan profesional.">
    <meta name="keywords" content="CRM, manajemen klien, invoice, SPK, projek, bisnis">
    <meta property="og:title" content="CRMKita — Sistem Manajemen Klien Profesional">
    <meta property="og:description" content="Kelola klien, projek, invoice, dan dokumen bisnis Anda dalam satu platform terintegrasi.">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=DM+Mono:wght@400;500&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --navy: #0f2744;
            --blue: #1e3a5f;
            --accent: #3b82f6;
            --light-blue: #60a5fa;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fff; color: #0f172a; overflow-x: hidden; }

        /* NAV */
        .nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            padding: 16px 0; transition: all 0.3s ease;
        }
        .nav.scrolled {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 20px rgba(0,0,0,0.08);
            padding: 12px 0;
        }
        .nav-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; }
        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-logo img { width: 36px; height: 36px; }
        .nav-logo-text { font-size: 20px; font-weight: 900; color: #fff; letter-spacing: -0.4px; transition: color 0.3s; }
        .nav.scrolled .nav-logo-text { color: #0f172a; }
        .nav-links { display: flex; align-items: center; gap: 28px; }
        .nav-link { font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.8); text-decoration: none; transition: color 0.2s; }
        .nav.scrolled .nav-link { color: #374151; }
        .nav-link:hover { color: #fff; }
        .nav.scrolled .nav-link:hover { color: var(--accent); }
        .btn-nav {
            padding: 9px 20px; background: var(--accent); color: #fff;
            border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none;
            transition: all 0.2s;
        }
        .btn-nav:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-nav-outline {
            padding: 9px 20px; border: 2px solid rgba(255,255,255,0.4); color: #fff;
            border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none;
            transition: all 0.2s; margin-right: 8px;
        }
        .nav.scrolled .btn-nav-outline { border-color: #d1d5db; color: #374151; }
        .btn-nav-outline:hover { background: rgba(255,255,255,0.1); }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--navy) 0%, #1a3a6b 40%, #1e4785 100%);
            display: flex; align-items: center; position: relative; overflow: hidden;
            padding: 100px 0 60px;
        }
        .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .hero-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
        }
        .hero-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; position: relative; z-index: 1; }
        .hero-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.4); color: #93c5fd; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 24px; letter-spacing: 0.5px; text-transform: uppercase; }
        .hero-title { font-size: 56px; font-weight: 900; color: #fff; line-height: 1.05; letter-spacing: -2px; margin-bottom: 20px; }
        .hero-title .accent { color: var(--light-blue); }
        .hero-desc { font-size: 17px; color: rgba(255,255,255,0.7); line-height: 1.7; margin-bottom: 36px; }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-hero-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 15px 28px; background: var(--accent); color: #fff;
            border-radius: 12px; font-size: 15px; font-weight: 700; text-decoration: none;
            box-shadow: 0 8px 24px rgba(59,130,246,0.5); transition: all 0.2s;
        }
        .btn-hero-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(59,130,246,0.6); }
        .btn-hero-wa {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 15px 28px; background: #25d366; color: #fff;
            border-radius: 12px; font-size: 15px; font-weight: 700; text-decoration: none;
            box-shadow: 0 8px 24px rgba(37,211,102,0.4); transition: all 0.2s;
        }
        .btn-hero-wa:hover { transform: translateY(-2px); }

        /* Animated Dashboard Box */
        .hero-visual { position: relative; }
        .dashboard-mockup {
            background: rgba(255,255,255,0.08); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15); border-radius: 20px;
            padding: 20px; overflow: hidden;
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
        .mock-header { display: flex; gap: 6px; margin-bottom: 16px; }
        .mock-dot { width: 10px; height: 10px; border-radius: 50%; }
        .mock-stats { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 14px; }
        .mock-stat { background: rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 12px; }
        .mock-stat-val { font-size: 20px; font-weight: 800; color: #fff; }
        .mock-stat-label { font-size: 10px; color: rgba(255,255,255,0.5); margin-top: 2px; }
        .mock-chart { background: rgba(255,255,255,0.06); border-radius: 10px; padding: 12px; height: 80px; display: flex; align-items: flex-end; gap: 6px; margin-bottom: 14px; }
        .mock-bar { flex: 1; border-radius: 4px 4px 0 0; opacity: 0.8; animation: growBar 1.5s ease-out forwards; transform-origin: bottom; }
        @keyframes growBar { from{transform:scaleY(0)} to{transform:scaleY(1)} }
        .mock-list { display: flex; flex-direction: column; gap: 6px; }
        .mock-list-item { display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.07); border-radius: 8px; padding: 8px 10px; }
        .mock-avatar { width: 24px; height: 24px; border-radius: 50%; }
        .mock-line { height: 8px; border-radius: 4px; background: rgba(255,255,255,0.2); flex: 1; }
        .mock-badge { height: 18px; width: 50px; border-radius: 20px; }

        /* SECTION COMMON */
        .section { padding: 100px 0; }
        .section-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: var(--accent); margin-bottom: 12px; }
        .section-title { font-size: 42px; font-weight: 900; color: #0f172a; letter-spacing: -1.5px; line-height: 1.1; margin-bottom: 16px; }
        .section-desc { font-size: 16px; color: #64748b; line-height: 1.7; max-width: 560px; }

        /* ABOUT SECTION */
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-app-mockup {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            border-radius: 20px; padding: 24px; position: relative; overflow: hidden;
            animation: float 5s ease-in-out infinite;
        }
        .input-mock { background: rgba(255,255,255,0.1); border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        .input-mock-label { font-size: 11px; color: rgba(255,255,255,0.5); margin-bottom: 2px; }
        .input-mock-value { font-size: 13px; font-weight: 600; color: #fff; }
        .input-mock-icon { font-size: 18px; }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1px; background: #e8edf3; border-radius: 20px; overflow: hidden; margin-top: 60px; }
        .stat-item { background: #fff; padding: 40px 32px; text-align: center; }
        .stat-num { font-size: 48px; font-weight: 900; color: var(--blue); letter-spacing: -2px; }
        .stat-label { font-size: 14px; color: #64748b; font-weight: 500; margin-top: 6px; }

        /* HOW IT WORKS */
        .how-section { background: #f8fafc; }
        .how-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: flex-start; }
        .timeline-list { display: flex; flex-direction: column; gap: 0; }
        .timeline-item {
            display: flex; gap: 16px; padding: 20px 16px; border-radius: 12px;
            cursor: pointer; transition: all 0.2s; border-left: 3px solid transparent;
            margin-bottom: 4px;
        }
        .timeline-item.active { background: #fff; border-left-color: var(--accent); box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .timeline-item:hover:not(.active) { background: rgba(59,130,246,0.05); }
        .timeline-num { width: 36px; height: 36px; border-radius: 50%; background: var(--accent); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px; flex-shrink: 0; }
        .timeline-item:not(.active) .timeline-num { background: #e2e8f0; color: #94a3b8; }
        .timeline-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .timeline-desc { font-size: 13px; color: #64748b; line-height: 1.6; }

        .how-visual { position: sticky; top: 100px; }
        .how-mockup {
            background: linear-gradient(135deg, var(--navy) 0%, #1e4785 100%);
            border-radius: 20px; padding: 24px; min-height: 360px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.4s ease;
        }
        .how-mockup-content { text-align: center; color: #fff; }
        .how-mockup-icon { font-size: 64px; margin-bottom: 16px; display: block; }
        .how-mockup-title { font-size: 20px; font-weight: 800; margin-bottom: 8px; }
        .how-mockup-desc { font-size: 14px; color: rgba(255,255,255,0.65); line-height: 1.6; }

        /* FEATURES */
        .features-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; margin-top: 50px; }
        .feature-card {
            background: #fff; border: 1px solid #e8edf3; border-radius: 16px; padding: 28px 24px;
            transition: all 0.3s ease; cursor: default;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.08); border-color: var(--accent); }
        .feature-icon { font-size: 32px; margin-bottom: 16px; display: block; }
        .feature-title { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
        .feature-desc { font-size: 13px; color: #64748b; line-height: 1.6; }

        /* TESTIMONIALS */
        .testimonials-section { background: var(--navy); }
        .marquee-wrapper { overflow: hidden; position: relative; margin-top: 50px; }
        .marquee-wrapper::before, .marquee-wrapper::after {
            content: ''; position: absolute; top: 0; bottom: 0; width: 100px; z-index: 10;
        }
        .marquee-wrapper::before { left: 0; background: linear-gradient(90deg, var(--navy), transparent); }
        .marquee-wrapper::after { right: 0; background: linear-gradient(-90deg, var(--navy), transparent); }
        .marquee-track {
            display: flex; gap: 20px; width: max-content;
            animation: marquee 30s linear infinite;
        }
        .marquee-track:hover { animation-play-state: paused; }
        @keyframes marquee { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
        .testi-card {
            background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px; padding: 24px; width: 300px; flex-shrink: 0;
        }
        .testi-stars { color: #fbbf24; font-size: 14px; margin-bottom: 12px; }
        .testi-text { font-size: 14px; color: rgba(255,255,255,0.75); line-height: 1.7; margin-bottom: 16px; }
        .testi-author { display: flex; align-items: center; gap: 10px; }
        .testi-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .testi-name { font-size: 13px; font-weight: 700; color: #fff; }
        .testi-role { font-size: 11px; color: rgba(255,255,255,0.4); }

        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, var(--blue) 0%, #2563eb 100%);
            padding: 100px 0; position: relative; overflow: hidden;
        }
        .cta-section::before {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.08) 0%, transparent 50%),
                              radial-gradient(circle at 70% 50%, rgba(255,255,255,0.05) 0%, transparent 50%);
        }
        .cta-inner { text-align: center; position: relative; z-index: 1; }
        .cta-title { font-size: 48px; font-weight: 900; color: #fff; letter-spacing: -1.5px; margin-bottom: 16px; }
        .cta-desc { font-size: 16px; color: rgba(255,255,255,0.75); margin-bottom: 40px; }
        .cta-actions { display: flex; justify-content: center; gap: 16px; flex-wrap: wrap; }

        /* CONTACT */
        .contact-section { background: #f8fafc; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; }
        .contact-info { display: flex; flex-direction: column; gap: 20px; }
        .contact-item { display: flex; gap: 16px; align-items: flex-start; }
        .contact-item-icon { width: 48px; height: 48px; background: var(--blue); color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .contact-item-title { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
        .contact-item-value { font-size: 13px; color: #64748b; }
        .contact-form-card { background: #fff; border-radius: 20px; padding: 32px; border: 1px solid #e8edf3; box-shadow: 0 4px 20px rgba(0,0,0,0.04); }
        .contact-input { width: 100%; padding: 12px 16px; border: 1.5px solid #d1d5db; border-radius: 10px; font-size: 14px; font-family: inherit; color: #0f172a; outline: none; transition: border-color 0.2s; margin-bottom: 14px; }
        .contact-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
        .contact-textarea { min-height: 120px; resize: vertical; }
        .btn-contact { width: 100%; padding: 13px; background: var(--accent); color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: inherit; transition: all 0.2s; }
        .btn-contact:hover { opacity: 0.9; transform: translateY(-1px); }

        /* FOOTER */
        .footer { background: var(--navy); padding: 50px 0 30px; }
        .footer-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .footer-top { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .footer-brand { }
        .footer-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .footer-logo-text { font-size: 20px; font-weight: 900; color: #fff; }
        .footer-desc { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.7; }
        .footer-col-title { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px; }
        .footer-link { display: block; font-size: 13px; color: rgba(255,255,255,0.6); text-decoration: none; margin-bottom: 8px; transition: color 0.2s; }
        .footer-link:hover { color: #fff; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { font-size: 12px; color: rgba(255,255,255,0.35); }

        /* Scroll reveal */
        .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="nav" id="navbar">
        <div class="nav-inner">
            <a href="#" class="nav-logo">
                <img src="{{ asset('images/logo.svg') }}" alt="CRMKita">
                <span class="nav-logo-text">CRMKita</span>
            </a>
            <div class="nav-links">
                <a href="#about" class="nav-link">Tentang</a>
                <a href="#features" class="nav-link">Fitur</a>
                <a href="#how" class="nav-link">Cara Kerja</a>
                <a href="#contact" class="nav-link">Kontak</a>
                <a href="https://wa.me/6289514392694" target="_blank" class="btn-nav-outline">💬 WhatsApp</a>
                <a href="{{ route('login') }}" class="btn-nav">Login Admin</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-grid"></div>
        <div class="hero-glow" style="width:500px;height:500px;background:#3b82f6;top:-100px;right:-100px;"></div>
        <div class="hero-glow" style="width:300px;height:300px;background:#1d4ed8;bottom:-50px;left:-50px;"></div>

        <div class="hero-inner">
            <div>
                <div class="hero-badge">
                    ✨ Solusi CRM Modern untuk Bisnis Indonesia
                </div>
                <h1 class="hero-title">
                    Kelola Klien<br>
                    Lebih <span class="accent">Cerdas</span><br>
                    & Profesional
                </h1>
                <p class="hero-desc">
                    CRMKita membantu Anda mengelola data klien, projek, invoice, SPK, dan seluruh administrasi bisnis dalam satu platform terintegrasi yang mudah dan modern.
                </p>
                <div class="hero-actions">
                    <a href="https://wa.me/6289514392694?text=Halo,%20saya%20tertarik%20dengan%20CRMKita.%20Bisa%20info%20lebih%20lanjut?" target="_blank" class="btn-hero-wa">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-primary">
                        Login Admin
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Animated Dashboard Mockup -->
            <div class="hero-visual">
                <div class="dashboard-mockup">
                    <div class="mock-header">
                        <div class="mock-dot" style="background:#ef4444;"></div>
                        <div class="mock-dot" style="background:#f59e0b;"></div>
                        <div class="mock-dot" style="background:#10b981;"></div>
                    </div>
                    <div class="mock-stats">
                        <div class="mock-stat"><div class="mock-stat-val">48</div><div class="mock-stat-label">Klien</div></div>
                        <div class="mock-stat"><div class="mock-stat-val">23</div><div class="mock-stat-label">Projek</div></div>
                        <div class="mock-stat"><div class="mock-stat-val">12</div><div class="mock-stat-label">Invoice</div></div>
                    </div>
                    <div class="mock-chart">
                        @foreach([40,65,45,80,60,90,75] as $h)
                        <div class="mock-bar" style="height:{{ $h }}%;background:linear-gradient(to top, #1d4ed8, #60a5fa);animation-delay:{{ $loop->index * 0.1 }}s;"></div>
                        @endforeach
                    </div>
                    <div class="mock-list">
                        @foreach(['PT. Maju Bersama','CV. Karya Digital','Budi Santoso'] as $i=>$name)
                        <div class="mock-list-item">
                            <div class="mock-avatar" style="background:{{ ['#3b82f6','#10b981','#f59e0b'][$i] }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;">{{ substr($name,0,1) }}</div>
                            <div class="mock-line"></div>
                            <div class="mock-badge" style="background:{{ ['rgba(16,185,129,0.3)','rgba(59,130,246,0.3)','rgba(245,158,11,0.3)'][$i] }};border-radius:20px;"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section" id="about">
        <div class="section-inner">
            <div class="about-grid">
                <div class="reveal">
                    <div class="about-app-mockup">
                        <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;">Form Input Klien</div>
                        <div class="input-mock">
                            <span class="input-mock-icon">👤</span>
                            <div><div class="input-mock-label">Nama Klien</div><div class="input-mock-value">Budi Santoso</div></div>
                        </div>
                        <div class="input-mock">
                            <span class="input-mock-icon">📱</span>
                            <div><div class="input-mock-label">WhatsApp</div><div class="input-mock-value">6281234567890</div></div>
                        </div>
                        <div class="input-mock">
                            <span class="input-mock-icon">🏢</span>
                            <div><div class="input-mock-label">Perusahaan</div><div class="input-mock-value">PT. Maju Bersama</div></div>
                        </div>
                        <div class="input-mock">
                            <span class="input-mock-icon">📁</span>
                            <div><div class="input-mock-label">Projek Aktif</div><div class="input-mock-value">Website Company Profile</div></div>
                        </div>
                        <div style="margin-top:16px;background:#3b82f6;border-radius:10px;padding:12px;text-align:center;font-size:14px;font-weight:700;color:#fff;">
                            ✅ Data Klien Tersimpan
                        </div>
                    </div>
                </div>
                <div class="reveal" style="transition-delay:0.2s;">
                    <div class="section-label">Tentang CRMKita</div>
                    <h2 class="section-title">Satu Platform, Semua yang Anda Butuhkan</h2>
                    <p class="section-desc">CRMKita dirancang khusus untuk freelancer, agensi, dan usaha kecil yang ingin mengelola bisnis lebih profesional tanpa kerumitan sistem yang kompleks.</p>
                    <div style="margin-top:28px;display:flex;flex-direction:column;gap:14px;">
                        @foreach(['Data klien terorganisir dengan rapi dan mudah dicari','Manajemen projek dengan tracking progress real-time','Invoice profesional dengan generate PDF otomatis','SPK / Surat Perintah Kerja yang siap ditandatangani','Catatan bisnis yang bisa diklasifikasikan per klien/projek'] as $item)
                        <div style="display:flex;gap:12px;align-items:center;">
                            <div style="width:22px;height:22px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span style="font-size:14px;color:#374151;font-weight:500;">{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid reveal">
                @foreach([['100+','Pengguna Aktif'],['500+','Klien Terkelola'],['98%','Kepuasan Pengguna'],['24/7','Support Tersedia']] as [$num,$label])
                <div class="stat-item">
                    <div class="stat-num">{{ $num }}</div>
                    <div class="stat-label">{{ $label }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="section how-section" id="how">
        <div class="section-inner">
            <div style="text-align:center;margin-bottom:50px;" class="reveal">
                <div class="section-label">Cara Penggunaan</div>
                <h2 class="section-title">Mulai dalam 4 Langkah Mudah</h2>
            </div>
            <div class="how-grid">
                <div class="timeline-list" id="timelineList">
                    @foreach([
                        ['icon'=>'🔑','title'=>'Login ke Dashboard','desc'=>'Masuk menggunakan akun admin Anda. Dashboard langsung menampilkan ringkasan semua data bisnis Anda.'],
                        ['icon'=>'👤','title'=>'Tambahkan Data Klien','desc'=>'Input data klien lengkap: nama, kontak, perusahaan, NIK, dan informasi lainnya. Semua terorganisir dan mudah dicari.'],
                        ['icon'=>'📁','title'=>'Buat & Kelola Projek','desc'=>'Hubungkan projek dengan klien, set deadline, update progress, dan pantau status setiap pekerjaan secara real-time.'],
                        ['icon'=>'🧾','title'=>'Generate Invoice & SPK','desc'=>'Buat invoice profesional dengan kalkulator otomatis, lalu download PDF siap kirim. SPK juga bisa di-generate dengan data lengkap.'],
                    ] as $i=>$step)
                    <div class="timeline-item {{ $i===0?'active':'' }}" onclick="selectStep({{ $i }})" id="step-{{ $i }}">
                        <div class="timeline-num">{{ $i+1 }}</div>
                        <div>
                            <div class="timeline-title">{{ $step['icon'] }} {{ $step['title'] }}</div>
                            <div class="timeline-desc">{{ $step['desc'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="how-visual reveal">
                    <div class="how-mockup" id="howMockup">
                        <div class="how-mockup-content" id="howContent">
                            <span class="how-mockup-icon">🔑</span>
                            <div class="how-mockup-title">Login ke Dashboard</div>
                            <div class="how-mockup-desc">Akses dashboard Anda yang personal dan penuh informasi bisnis.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="section" id="features">
        <div class="section-inner">
            <div class="reveal" style="text-align:center;margin-bottom:10px;">
                <div class="section-label">Fitur Unggulan</div>
                <h2 class="section-title">Semua yang Anda Butuhkan</h2>
                <p class="section-desc" style="margin:0 auto;">Dari manajemen klien hingga dokumen legal bisnis, semuanya ada dalam satu aplikasi.</p>
            </div>
            <div class="features-grid">
                @foreach([
                    ['icon'=>'👥','title'=>'Manajemen Klien','desc'=>'Data klien lengkap: kontak, NIK, perusahaan, NPWP, histori projek dan invoice dalam satu profil.'],
                    ['icon'=>'📁','title'=>'Tracking Projek','desc'=>'Monitor progress projek dengan progress bar, deadline tracker, dan status update real-time.'],
                    ['icon'=>'🧾','title'=>'Invoice PDF','desc'=>'Generate invoice profesional dengan kalkulasi otomatis (PPN, diskon, DP) dan download PDF.'],
                    ['icon'=>'📄','title'=>'SPK Digital','desc'=>'Surat Perintah Kerja lengkap dengan kolom tanda tangan yang bisa di-generate menjadi PDF.'],
                    ['icon'=>'📝','title'=>'Catatan Bisnis','desc'=>'Simpan catatan bebas yang bisa dikaitkan ke klien atau projek tertentu. Bisa disematkan di dashboard.'],
                    ['icon'=>'📊','title'=>'Dashboard Analytics','desc'=>'Chart revenue, status projek, aktivitas terbaru, dan statistik bisnis lengkap di satu halaman.'],
                    ['icon'=>'🎨','title'=>'Custom Tema','desc'=>'Kustomisasi warna sidebar, warna aksen, dan tampilan dashboard sesuai selera per akun pengguna.'],
                    ['icon'=>'🔒','title'=>'Keamanan Terjamin','desc'=>'Login aman dengan proteksi session, CSRF protection, validasi input, dan soft delete data.'],
                    ['icon'=>'📱','title'=>'Responsive Design','desc'=>'Antarmuka yang responsive dan nyaman digunakan di desktop maupun perangkat mobile.'],
                ] as $feat)
                <div class="feature-card reveal">
                    <span class="feature-icon">{{ $feat['icon'] }}</span>
                    <div class="feature-title">{{ $feat['title'] }}</div>
                    <div class="feature-desc">{{ $feat['desc'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="section testimonials-section">
        <div class="section-inner">
            <div style="text-align:center;" class="reveal">
                <div class="section-label" style="color:#60a5fa;">Testimoni</div>
                <h2 class="section-title" style="color:#fff;">Apa Kata Pengguna Kami</h2>
            </div>
        </div>
        <div class="marquee-wrapper" style="margin-top:40px;">
            <div class="marquee-track">
                @php $testimonials = [
                    ['text'=>'CRMKita benar-benar mengubah cara saya mengelola klien. Invoice yang dulu manual sekarang bisa dibuat dalam hitungan menit!','name'=>'Reza Firmansyah','role'=>'Web Developer Freelance','star'=>5],
                    ['text'=>'Dashboard-nya informatif banget. Saya bisa langsung tahu berapa revenue bulan ini dan projek mana yang hampir deadline.','name'=>'Sarah Amelia','role'=>'Digital Agency Owner','star'=>5],
                    ['text'=>'Fitur SPK-nya sangat membantu. Klien jadi lebih percaya karena ada dokumen resmi yang bisa langsung di-print.','name'=>'Budi Hartono','role'=>'Konsultan IT','star'=>5],
                    ['text'=>'Tampilan yang bersih dan modern. Mudah dipahami bahkan untuk yang baru pertama pakai CRM.','name'=>'Dewi Kusuma','role'=>'UX Designer','star'=>5],
                    ['text'=>'Tracking progress projek jadi jauh lebih mudah. Deadline ga pernah kelewatan lagi berkat reminder di dashboard.','name'=>'Andi Prasetyo','role'=>'Software House','star'=>5],
                    ['text'=>'Integrasi invoice dengan data klien dan projek sangat seamless. Hemat waktu administratif sampai 60%!','name'=>'Rina Sari','role'=>'Marketing Consultant','star'=>5],
                ]; @endphp
                @foreach(array_merge($testimonials, $testimonials) as $t)
                <div class="testi-card">
                    <div class="testi-stars">{{ str_repeat('★', $t['star']) }}</div>
                    <div class="testi-text">"{{ $t['text'] }}"</div>
                    <div class="testi-author">
                        <div style="width:36px;height:36px;border-radius:50%;background:#3b82f6;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;">{{ substr($t['name'],0,1) }}</div>
                        <div>
                            <div class="testi-name">{{ $t['name'] }}</div>
                            <div class="testi-role">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="section-inner cta-inner">
            <div class="reveal">
                <h2 class="cta-title">Siap Kelola Bisnis Lebih Profesional?</h2>
                <p class="cta-desc">Dapatkan akses penuh ke CRMKita sekarang. Hubungi kami via WhatsApp untuk konsultasi dan demo.</p>
                <div class="cta-actions">
                    <a href="https://wa.me/6289514392694?text=Halo!%20Saya%20tertarik%20dengan%20CRMKita.%20Bisa%20minta%20demo?" target="_blank" class="btn-hero-wa">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Chat WhatsApp Sekarang
                    </a>
                    <a href="#contact" class="btn-hero-primary" style="background:rgba(255,255,255,0.2);box-shadow:none;">
                        Kirim Pesan →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="section contact-section" id="contact">
        <div class="section-inner">
            <div style="text-align:center;margin-bottom:50px;" class="reveal">
                <div class="section-label">Hubungi Kami</div>
                <h2 class="section-title">Ada Pertanyaan? Kami Siap Membantu</h2>
            </div>
            <div class="contact-grid">
                <div class="contact-info reveal">
                    @foreach([
                        ['icon'=>'💬','title'=>'WhatsApp','value'=>'+62 895-1439-2694','link'=>'https://wa.me/6289514392694'],
                        ['icon'=>'✉️','title'=>'Email','value'=>'noreply@arifsiddikm.com','link'=>'mailto:noreply@arifsiddikm.com'],
                        ['icon'=>'⏰','title'=>'Jam Operasional','value'=>'Senin – Sabtu, 09.00 – 18.00 WIB'],
                    ] as $ci)
                    <div class="contact-item">
                        <div class="contact-item-icon">{{ $ci['icon'] }}</div>
                        <div>
                            <div class="contact-item-title">{{ $ci['title'] }}</div>
                            @if(isset($ci['link']))
                            <a href="{{ $ci['link'] }}" target="_blank" class="contact-item-value" style="color:var(--accent);text-decoration:none;font-weight:600;">{{ $ci['value'] }}</a>
                            @else
                            <div class="contact-item-value">{{ $ci['value'] }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="contact-form-card reveal" style="transition-delay:0.2s;">
                    @if(session('success'))
                    <div style="background:#dcfce7;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:14px;color:#166534;">
                        ✅ {{ session('success') }}
                    </div>
                    @endif
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div>
                                <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:5px;">Nama *</label>
                                <input type="text" name="name" class="contact-input" placeholder="Nama Anda" value="{{ old('name') }}" required style="margin-bottom:0;">
                                @error('name')<div style="font-size:12px;color:#ef4444;margin-top:3px;">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:5px;">Telepon</label>
                                <input type="text" name="phone" class="contact-input" placeholder="628xxxxxxxxxx" value="{{ old('phone') }}" style="margin-bottom:0;">
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:5px;">Email *</label>
                            <input type="email" name="email" class="contact-input" placeholder="email@example.com" value="{{ old('email') }}" required style="margin-bottom:0;">
                            @error('email')<div style="font-size:12px;color:#ef4444;margin-top:3px;">{{ $message }}</div>@enderror
                        </div>
                        <div style="margin-top:12px;">
                            <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:5px;">Subjek</label>
                            <input type="text" name="subject" class="contact-input" placeholder="Subjek pesan..." value="{{ old('subject') }}" style="margin-bottom:0;">
                        </div>
                        <div style="margin-top:12px;">
                            <label style="font-size:13px;font-weight:600;color:#374151;display:block;margin-bottom:5px;">Pesan *</label>
                            <textarea name="message" class="contact-input contact-textarea" placeholder="Tulis pesan Anda..." required style="margin-bottom:0;">{{ old('message') }}</textarea>
                            @error('message')<div style="font-size:12px;color:#ef4444;margin-top:3px;">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn-contact" style="margin-top:16px;">
                            Kirim Pesan 📨
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-top">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="{{ asset('images/logo.svg') }}" alt="CRMKita" style="width:32px;height:32px;">
                        <div class="footer-logo-text">CRMKita</div>
                    </div>
                    <div class="footer-desc">Solusi CRM modern untuk freelancer, agensi, dan usaha kecil Indonesia. Kelola klien, projek, dan invoice dengan lebih profesional.</div>
                </div>
                <div>
                    <div class="footer-col-title">Navigasi</div>
                    <a href="#about" class="footer-link">Tentang</a>
                    <a href="#how" class="footer-link">Cara Kerja</a>
                    <a href="#features" class="footer-link">Fitur</a>
                    <a href="#contact" class="footer-link">Kontak</a>
                </div>
                <div>
                    <div class="footer-col-title">Akses</div>
                    <a href="{{ route('login') }}" class="footer-link">Login Admin</a>
                    <a href="https://wa.me/6289514392694" target="_blank" class="footer-link">WhatsApp</a>
                    <a href="mailto:noreply@arifsiddikm.com" class="footer-link">Email</a>
                    <a href="https://instagram.com/arifsiddikm/" target="_blank" rel="noopener" class="footer-link" style="display:inline-flex;align-items:center;gap:6px;">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        Instagram
                    </a>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-copy">© {{ date('Y') }} CRMKita. Dibuat dengan ❤️ untuk bisnis Indonesia.</div>
                <div class="footer-social" style="display:flex;align-items:center;gap:14px;">
                    <a href="https://instagram.com/arifsiddikm/" target="_blank" rel="noopener" title="Instagram CRMKita" aria-label="Instagram"
                       style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.75);transition:all 0.2s;text-decoration:none;"
                       onmouseover="this.style.background='linear-gradient(135deg,#f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%)';this.style.color='#fff';this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.color='rgba(255,255,255,0.75)';this.style.transform=''">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="https://wa.me/6289514392694" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp"
                       style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.75);transition:all 0.2s;text-decoration:none;"
                       onmouseover="this.style.background='#25d366';this.style.color='#fff';this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.color='rgba(255,255,255,0.75)';this.style.transform=''">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                    <a href="mailto:noreply@arifsiddikm.com" title="Email" aria-label="Email"
                       style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.75);transition:all 0.2s;text-decoration:none;"
                       onmouseover="this.style.background='#3b82f6';this.style.color='#fff';this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.color='rgba(255,255,255,0.75)';this.style.transform=''">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
    });

    // Timeline how-it-works
    const steps = [
        { icon: '🔑', title: 'Login ke Dashboard', desc: 'Masuk dengan akun admin. Dashboard menampilkan statistik lengkap bisnis Anda.' },
        { icon: '👤', title: 'Tambahkan Data Klien', desc: 'Input data klien dengan lengkap. Semua tersimpan rapi dan mudah dicari kapanpun.' },
        { icon: '📁', title: 'Buat & Kelola Projek', desc: 'Hubungkan projek ke klien, pantau progress dan deadline secara real-time.' },
        { icon: '🧾', title: 'Generate Invoice & SPK', desc: 'Buat dokumen profesional dengan hitungan otomatis dan download PDF siap kirim.' },
    ];

    let currentStep = 0;
    let autoTimer;

    function selectStep(index) {
        currentStep = index;
        clearInterval(autoTimer);
        updateStep();
        startAuto();
    }

    function updateStep() {
        document.querySelectorAll('.timeline-item').forEach((el, i) => {
            el.classList.toggle('active', i === currentStep);
        });
        const step = steps[currentStep];
        const content = document.getElementById('howContent');
        content.style.opacity = '0';
        content.style.transform = 'translateY(10px)';
        setTimeout(() => {
            content.innerHTML = `<span class="how-mockup-icon">${step.icon}</span><div class="how-mockup-title">${step.title}</div><div class="how-mockup-desc">${step.desc}</div>`;
            content.style.transition = 'opacity 0.3s, transform 0.3s';
            content.style.opacity = '1';
            content.style.transform = 'translateY(0)';
        }, 200);
    }

    function startAuto() {
        autoTimer = setInterval(() => {
            currentStep = (currentStep + 1) % steps.length;
            updateStep();
        }, 2500);
    }

    startAuto();

    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 80);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    @if(session('success'))
    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 4000 });
    @endif
    </script>
</body>
</html>
