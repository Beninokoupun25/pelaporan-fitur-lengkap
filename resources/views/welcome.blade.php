<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPEDULI - Sistem Pelaporan Sampah Ilegal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --green:       #16a34a;
            --green-dark:  #15803d;
            --green-light: #dcfce7;
            --green-mid:   #bbf7d0;
            --amber:       #f59e0b;
            --white:       #ffffff;
            --off-white:   #f9fafb;
            --gray-100:    #f1f5f9;
            --gray-200:    #e2e8f0;
            --gray-400:    #94a3b8;
            --gray-600:    #475569;
            --gray-800:    #1e293b;
            --gray-900:    #0f172a;
            --radius:      12px;
            --radius-lg:   20px;
            --shadow:      0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
            --shadow-lg:   0 8px 32px rgba(0,0,0,.1);
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--gray-800);
            background: var(--white);
            overflow-x: hidden;
        }
        a { text-decoration: none; }
        img { max-width: 100%; display: block; }

        /* ── NAVBAR ── */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 999;
            padding: 1rem 0;
            transition: all .3s ease;
        }
        .navbar.scrolled {
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-200);
            padding: .7rem 0;
            box-shadow: var(--shadow);
        }
        .nav-wrap {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .nav-brand {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
            display: flex;
            align-items: center;
            gap: .4rem;
            transition: color .3s;
        }
        .nav-brand i { color: var(--amber); }
        .navbar.scrolled .nav-brand { color: var(--green); }

        .nav-center {
            display: flex;
            align-items: center;
            gap: .1rem;
            list-style: none;
        }
        .nav-center a {
            color: rgba(255,255,255,.85);
            font-size: .875rem;
            font-weight: 500;
            padding: .4rem .8rem;
            border-radius: 50px;
            transition: all .2s;
        }
        .nav-center a:hover { background: rgba(255,255,255,.15); color: #fff; }
        .navbar.scrolled .nav-center a { color: var(--gray-600); }
        .navbar.scrolled .nav-center a:hover { background: var(--green-light); color: var(--green); }

        .nav-right { display: flex; align-items: center; gap: .5rem; }

        .btn-nv {
            display: inline-flex; align-items: center; gap: .4rem;
            font-family: inherit; font-weight: 600; cursor: pointer;
            border: none; transition: all .2s; border-radius: 50px;
            font-size: .85rem; padding: .5rem 1.15rem;
        }
        .btn-nv-outline {
            background: transparent;
            border: 1.5px solid rgba(255,255,255,.45);
            color: #fff;
        }
        .btn-nv-outline:hover { background: rgba(255,255,255,.15); }
        .navbar.scrolled .btn-nv-outline { border-color: var(--green); color: var(--green); }
        .navbar.scrolled .btn-nv-outline:hover { background: var(--green-light); }
        .btn-nv-fill {
            background: var(--amber); color: var(--gray-900);
            border: 1.5px solid var(--amber);
        }
        .btn-nv-fill:hover { background: #d97706; border-color: #d97706; transform: translateY(-1px); }

        .nav-toggle {
            display: none;
            flex-direction: column;
            gap: 5px; cursor: pointer;
            padding: 4px; background: none; border: none;
        }
        .nav-toggle span {
            display: block; width: 22px; height: 2px;
            background: #fff; border-radius: 2px; transition: all .3s;
        }
        .navbar.scrolled .nav-toggle span { background: var(--gray-800); }

        .mobile-nav {
            display: none;
            position: fixed; inset: 0;
            background: #fff; z-index: 1000;
            padding: 5rem 2rem 2rem;
            flex-direction: column;
        }
        .mobile-nav.open { display: flex; }
        .mobile-close {
            position: absolute; top: 1.25rem; right: 1.5rem;
            background: var(--gray-100); border: none;
            width: 36px; height: 36px; border-radius: 50%;
            font-size: 1rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--gray-800);
        }
        .mobile-nav a {
            font-size: 1.2rem; font-weight: 700; color: var(--gray-800);
            padding: .8rem 0; border-bottom: 1px solid var(--gray-100); display: block;
        }
        .mob-cta { margin-top: 1.5rem; display: flex; flex-direction: column; gap: .75rem; }
        .mob-cta a {
            text-align: center; font-size: 1rem;
            border-radius: 50px; padding: .75rem; border-bottom: none;
        }
        .mob-login { border: 1.5px solid var(--green) !important; color: var(--green) !important; }
        .mob-reg   { background: var(--amber); color: var(--gray-900) !important; }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, var(--green-dark) 0%, var(--green) 60%, #22c55e 100%);
            min-height: 100vh;
            display: flex; align-items: center;
            position: relative; overflow: hidden;
            padding: 7rem 0 6rem;
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(circle at 15% 50%, rgba(255,255,255,.07) 0%, transparent 50%),
                radial-gradient(circle at 85% 20%, rgba(255,255,255,.05) 0%, transparent 40%);
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute; bottom: -1px; left: 0; right: 0;
            height: 70px;
            background: var(--white);
            clip-path: ellipse(55% 100% at 50% 100%);
        }
        .hero-inner {
            max-width: 1140px; margin: 0 auto; padding: 0 1.5rem;
            display: grid; grid-template-columns: 1fr 1fr;
            align-items: center; gap: 3rem;
            position: relative; z-index: 1;
        }
        .hero-label {
            display: inline-flex; align-items: center; gap: .5rem;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.22);
            color: rgba(255,255,255,.9);
            font-size: .75rem; font-weight: 600;
            letter-spacing: .07em; text-transform: uppercase;
            padding: .32rem .85rem; border-radius: 50px; margin-bottom: 1.2rem;
        }
        .label-dot {
            width: 6px; height: 6px; background: var(--amber);
            border-radius: 50%; animation: blink 2s ease infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

        h1.hero-title {
            font-size: clamp(2.1rem, 5vw, 3.3rem);
            font-weight: 800; color: #fff;
            line-height: 1.1; letter-spacing: -1px; margin-bottom: 1.2rem;
        }
        h1.hero-title span { color: var(--amber); }

        .hero-desc {
            font-size: clamp(.9rem, 2vw, 1.05rem);
            color: rgba(255,255,255,.75);
            line-height: 1.75; margin-bottom: 2rem;
            font-weight: 400; max-width: 480px;
        }
        .hero-actions {
            display: flex; flex-wrap: wrap; gap: .75rem; margin-bottom: 2.5rem;
        }
        .btn-hw {
            background: #fff; color: var(--green); border: none;
            padding: .7rem 1.7rem; border-radius: 50px;
            font-family: inherit; font-size: .95rem; font-weight: 700;
            display: inline-flex; align-items: center; gap: .45rem;
            cursor: pointer; transition: all .2s;
            box-shadow: 0 4px 18px rgba(0,0,0,.12);
        }
        .btn-hw:hover { transform: translateY(-2px); box-shadow: 0 8px 26px rgba(0,0,0,.18); color: var(--green); }
        .btn-hg {
            background: rgba(255,255,255,.12);
            border: 1.5px solid rgba(255,255,255,.32);
            color: #fff; padding: .7rem 1.7rem; border-radius: 50px;
            font-family: inherit; font-size: .95rem; font-weight: 600;
            display: inline-flex; align-items: center; gap: .45rem;
            cursor: pointer; transition: all .2s;
        }
        .btn-hg:hover { background: rgba(255,255,255,.2); color: #fff; }

        .hero-stats { display: flex; flex-wrap: wrap; gap: 2rem; }
        .h-stat-val {
            font-size: 1.8rem; font-weight: 800;
            color: #fff; line-height: 1;
        }
        .h-stat-lbl {
            font-size: .75rem; color: rgba(255,255,255,.6);
            margin-top: .2rem; text-transform: uppercase; letter-spacing: .07em;
        }

        .hero-img-side { display: flex; justify-content: center; }
        .hero-img-card {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: var(--radius-lg); padding: 2.5rem;
            display: flex; align-items: center; justify-content: center;
            backdrop-filter: blur(6px);
        }
        .hero-img-card img {
            width: clamp(170px, 25vw, 270px);
            animation: float 5s ease-in-out infinite;
            filter: drop-shadow(0 14px 28px rgba(0,0,0,.2));
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }

        /* ── SECTIONS ── */
        .section { padding: 5rem 0; }
        .section.bg-off { background: var(--off-white); }
        .wrap { max-width: 1140px; margin: 0 auto; padding: 0 1.5rem; }

        .sec-head { margin-bottom: 3rem; }
        .sec-head.c { text-align: center; }
        .sec-head.c .sec-sub { margin: 0 auto; }

        .sec-tag {
            display: inline-flex; align-items: center; gap: .4rem;
            background: var(--green-light); color: var(--green);
            font-size: .72rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; padding: .28rem .85rem; border-radius: 50px; margin-bottom: 1rem;
        }
        .sec-title {
            font-size: clamp(1.55rem, 4vw, 2.1rem);
            font-weight: 800; color: var(--gray-900);
            letter-spacing: -.5px; line-height: 1.15; margin-bottom: .7rem;
        }
        .sec-sub {
            font-size: .95rem; color: var(--gray-400); line-height: 1.7; max-width: 560px;
        }

        /* ── FEATURES ── */
        .feat-grid {
            display: grid; grid-template-columns: repeat(3,1fr); gap: 1.25rem;
        }
        .feat-card {
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg); padding: 1.75rem;
            transition: all .25s ease;
        }
        .feat-card:hover {
            border-color: var(--green-mid);
            transform: translateY(-4px); box-shadow: var(--shadow-lg);
        }
        .feat-icon {
            width: 46px; height: 46px; background: var(--green-light);
            border-radius: var(--radius); display: flex;
            align-items: center; justify-content: center; margin-bottom: 1.2rem;
        }
        .feat-icon i { color: var(--green); font-size: 1rem; }
        .feat-card h3 { font-size: 1rem; font-weight: 700; color: var(--gray-900); margin-bottom: .55rem; }
        .feat-card p  { font-size: .85rem; color: var(--gray-400); line-height: 1.65; }

        /* ── STATS ── */
        .stat-grid {
            display: grid; grid-template-columns: repeat(4,1fr); gap: 1.25rem;
        }
        .stat-card {
            border-radius: var(--radius-lg); padding: 1.75rem; text-align: center;
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card.c1 { background: var(--green); color: #fff; }
        .stat-card.c2 { background: var(--green-dark); color: #fff; }
        .stat-card.c3 { background: var(--amber); color: var(--gray-900); }
        .stat-card.c4 { background: var(--green-light); color: var(--green-dark); }
        .stat-num { font-size: clamp(2rem, 4vw, 2.7rem); font-weight: 800; line-height: 1; margin-bottom: .3rem; }
        .stat-lbl  { font-size: .9rem; font-weight: 600; margin-bottom: .2rem; }
        .stat-card small { font-size: .78rem; opacity: .75; }

        /* ── ABOUT ── */
        .about-layout {
            display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
        }
        .about-img-bg {
            background: linear-gradient(135deg, var(--green-light), var(--green-mid));
            border-radius: var(--radius-lg); padding: 3rem;
            display: flex; align-items: center; justify-content: center;
        }
        .about-img-bg img {
            width: clamp(160px, 22vw, 250px);
            filter: drop-shadow(0 10px 20px rgba(22,163,74,.18));
        }
        .about-list {
            display: grid; grid-template-columns: 1fr 1fr; gap: .85rem; margin-top: 2rem;
        }
        .about-item { display: flex; align-items: flex-start; gap: .65rem; }
        .abt-icon {
            width: 34px; height: 34px; background: var(--green-light);
            border-radius: 8px; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0; margin-top: .1rem;
        }
        .abt-icon i { color: var(--green); font-size: .8rem; }
        .about-item h6 { font-size: .875rem; font-weight: 700; color: var(--gray-900); margin-bottom: .1rem; }
        .about-item small { font-size: .78rem; color: var(--gray-400); }

        /* ── CTA ── */
        .cta-box {
            background: linear-gradient(135deg, var(--green-dark), var(--green));
            border-radius: var(--radius-lg);
            padding: clamp(3rem, 6vw, 4.5rem) 2rem;
            text-align: center; position: relative; overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 75% 30%, rgba(255,255,255,.08), transparent 60%);
            pointer-events: none;
        }
        .cta-box h2 {
            font-size: clamp(1.6rem, 4vw, 2.3rem); font-weight: 800;
            color: #fff; letter-spacing: -.5px; margin-bottom: .8rem;
            position: relative; z-index: 1;
        }
        .cta-box p {
            color: rgba(255,255,255,.72); font-size: .98rem; line-height: 1.7;
            max-width: 500px; margin: 0 auto 2rem;
            position: relative; z-index: 1;
        }
        .cta-btns {
            display: flex; flex-wrap: wrap; gap: .75rem;
            justify-content: center; position: relative; z-index: 1;
        }

        /* ── FOOTER ── */
        .footer { background: var(--gray-900); padding: 4rem 0 2rem; }
        .footer-grid {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 2.5rem; margin-bottom: 3rem;
        }
        .footer-brand {
            font-size: 1.3rem; font-weight: 800; color: #fff;
            display: flex; align-items: center; gap: .4rem; margin-bottom: .85rem;
        }
        .footer-brand i { color: var(--amber); }
        .footer-about { font-size: .875rem; color: rgba(255,255,255,.4); line-height: 1.7; margin-bottom: 1.5rem; }
        .footer-socials { display: flex; gap: .5rem; }
        .footer-socials a {
            width: 34px; height: 34px; background: rgba(255,255,255,.07);
            border-radius: 8px; display: flex; align-items: center;
            justify-content: center; color: rgba(255,255,255,.45);
            font-size: .8rem; transition: all .2s;
        }
        .footer-socials a:hover { background: var(--green); color: #fff; }
        .footer-col h5 {
            font-size: .75rem; font-weight: 700; color: rgba(255,255,255,.32);
            text-transform: uppercase; letter-spacing: .1em; margin-bottom: 1.2rem;
        }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: .6rem; }
        .footer-links a { font-size: .875rem; color: rgba(255,255,255,.48); transition: color .2s; }
        .footer-links a:hover { color: #4ade80; }
        .f-contact li {
            display: flex; gap: .65rem; align-items: flex-start; margin-bottom: .65rem;
        }
        .f-contact i { color: var(--green); font-size: .78rem; margin-top: .2rem; flex-shrink: 0; }
        .f-contact span { font-size: .875rem; color: rgba(255,255,255,.48); line-height: 1.5; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.07); padding-top: 1.75rem;
            display: flex; justify-content: space-between;
            align-items: center; flex-wrap: wrap; gap: .75rem;
        }
        .footer-bottom p { font-size: .82rem; color: rgba(255,255,255,.28); }
        .footer-bottom a { color: #4ade80; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .feat-grid  { grid-template-columns: repeat(2,1fr); }
            .stat-grid  { grid-template-columns: repeat(2,1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .nav-center, .nav-right { display: none; }
            .nav-toggle { display: flex; }
            .hero-inner { grid-template-columns: 1fr; text-align: center; }
            .hero-desc  { margin-left: auto; margin-right: auto; }
            .hero-actions { justify-content: center; }
            .hero-stats   { justify-content: center; }
            .hero-img-side { order: -1; }
            .hero::after { height: 45px; }
            .about-layout { grid-template-columns: 1fr; }
        }
        @media (max-width: 540px) {
            .feat-grid  { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .about-list { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-wrap">
        <a href="#home" class="nav-brand"><i class="fas fa-leaf"></i>SIPEDULI</a>
        <ul class="nav-center">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#kontak">Kontak</a></li>
            <li><a href="{{ route('map.index') }}"><i class="fas fa-map-marked-alt" style="font-size:.75rem;margin-right:.3rem;"></i>Peta</a></li>
        </ul>
        <div class="nav-right">
            <a href="{{ route('login') }}" class="btn-nv btn-nv-outline"><i class="fas fa-sign-in-alt"></i>Login Petugas</a>
            <a href="{{ route('masyarakat.laporan.create') }}" class="btn-nv btn-nv-fill"><i class="fas fa-camera"></i>Buat Laporan</a>
        </div>
        <button class="nav-toggle" id="navToggle" aria-label="Buka menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-nav" id="mobileNav">
    <button class="mobile-close" id="mobileClose">✕</button>
    <a href="#home">Beranda</a>
    <a href="#fitur">Fitur</a>
    <a href="#tentang">Tentang</a>
    <a href="#kontak">Kontak</a>
    <a href="{{ route('map.index') }}">Peta Interaktif</a>
    <div class="mob-cta">
        <a href="{{ route('login') }}" class="mob-login">Login Petugas</a>
        <a href="{{ route('masyarakat.laporan.create') }}" class="mob-reg">Buat Laporan</a>
    </div>
</div>

<!-- HERO -->
<section id="home" class="hero">
    <div class="hero-inner">
        <div>
            <div class="hero-label"><span class="label-dot"></span>SIG — Kota Ambon</div>
            <h1 class="hero-title">Selamat Datang di<br><span>SIPEDULI</span></h1>
            <p class="hero-desc">
                Sistem Pelaporan dan Monitoring Tempat Sampah Ilegal berbasis
                Sistem Informasi Geografis (SIG) untuk Kota Ambon yang lebih bersih dan sehat.
            </p>
            <div class="hero-actions">
                <a href="{{ route('masyarakat.laporan.create') }}" class="btn-hw"><i class="fas fa-camera"></i>Buat Laporan</a>
                <a href="{{ route('map.index') }}" class="btn-hg"><i class="fas fa-map-marked-alt"></i>Lihat Peta</a>
            </div>
            <div class="hero-stats">
                <div>
                    <div class="h-stat-val">220+</div>
                    <div class="h-stat-lbl">Ton Sampah / Hari</div>
                </div>
            </div>
        </div>
        <div class="hero-img-side">
            <div class="hero-img-card">
                <img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" alt="Ilustrasi SIPEDULI">
            </div>
        </div>
    </div>
</section>

<!-- FITUR -->
<section id="fitur" class="section bg-off">
    <div class="wrap">
        <div class="sec-head c">
            <span class="sec-tag"><i class="fas fa-star"></i>Fitur Unggulan</span>
            <h2 class="sec-title">Kemudahan dalam Satu Platform</h2>
            <p class="sec-sub">Lapor, pantau, dan kelola sampah ilegal di Kota Ambon dengan mudah dan transparan.</p>
        </div>
        <div class="feat-grid">
            <div class="feat-card">
                <div class="feat-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>Peta Interaktif</h3>
                <p>Lihat sebaran titik sampah ilegal di Kota Ambon secara real-time dengan peta interaktif yang mudah digunakan.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon"><i class="fas fa-camera"></i></div>
                <h3>Lapor Sampah</h3>
                <p>Laporkan lokasi sampah ilegal dengan foto dan deskripsi lengkap. Sertakan titik koordinat untuk akurasi data.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Monitoring</h3>
                <p>Pantau status laporan Anda secara real-time dan dapatkan notifikasi setiap ada perubahan status.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon"><i class="fas fa-bell"></i></div>
                <h3>Notifikasi</h3>
                <p>Terima notifikasi otomatis saat laporan diverifikasi, diproses, atau selesai ditangani petugas.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon"><i class="fas fa-chart-pie"></i></div>
                <h3>Statistik</h3>
                <p>Lihat statistik lengkap tentang penanganan sampah, kinerja petugas, dan tren laporan per wilayah.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon"><i class="fas fa-users"></i></div>
                <h3>Kolaborasi</h3>
                <p>Masyarakat, petugas, dan admin berkolaborasi dalam satu sistem untuk penanganan yang lebih efektif.</p>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="section">
    <div class="wrap">
        <div class="sec-head c">
            <span class="sec-tag"><i class="fas fa-chart-bar"></i>Data & Statistik</span>
            <h2 class="sec-title">Statistik Kota Ambon</h2>
            <p class="sec-sub">Data terkini kondisi persampahan di Kota Ambon sebagai dasar pembangunan sistem ini.</p>
        </div>
        <div class="stat-grid">
            <div class="stat-card c1">
                <div class="stat-num">220</div>
                <div class="stat-lbl">Ton Sampah/Hari</div>
                <small>Volume sampah harian kota</small>
            </div>
            <div class="stat-card c3">
                <div class="stat-num">5</div>
                <div class="stat-lbl">Kecamatan</div>
                <small>Wilayah cakupan sistem</small>
            </div>
            <div class="stat-card c2">
                <div class="stat-num">3</div>
                <div class="stat-lbl">Peran Pengguna</div>
                <small>Admin, petugas, masyarakat</small>
            </div>
            <div class="stat-card c4">
                <div class="stat-num">24/7</div>
                <div class="stat-lbl">Sistem Aktif</div>
                <small>Pelaporan kapan saja</small>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="section bg-off">
    <div class="wrap">
        <div class="about-layout">
            <div class="about-img-bg">
                <img src="https://cdn-icons-png.flaticon.com/512/3004/3004458.png" alt="Tentang SIPEDULI">
            </div>
            <div>
                <span class="sec-tag"><i class="fas fa-info-circle"></i>Tentang</span>
                <h2 class="sec-title">Tentang SIPEDULI</h2>
                <p class="sec-sub">
                    SIPEDULI adalah platform digital yang memungkinkan masyarakat melaporkan lokasi
                    sampah ilegal secara real-time. Dengan integrasi Sistem Informasi Geografis (SIG),
                    petugas dapat memantau dan menangani laporan dengan lebih efisien dan transparan.
                </p>
                <div class="about-list">
                    <div class="about-item">
                        <div class="abt-icon"><i class="fas fa-mobile-alt"></i></div>
                        <div><h6>Mudah Digunakan</h6><small>Antarmuka yang sederhana</small></div>
                    </div>
                    <div class="about-item">
                        <div class="abt-icon"><i class="fas fa-bolt"></i></div>
                        <div><h6>Real-time</h6><small>Update data langsung</small></div>
                    </div>
                    <div class="about-item">
                        <div class="abt-icon"><i class="fas fa-crosshairs"></i></div>
                        <div><h6>Akurat</h6><small>Koordinat GPS presisi</small></div>
                    </div>
                    <div class="about-item">
                        <div class="abt-icon"><i class="fas fa-eye"></i></div>
                        <div><h6>Transparan</h6><small>Pantau status laporan</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="wrap">
        <div class="cta-box">
            <h2>Siap Berkontribusi?</h2>
            <p>Mari bersama-sama menjaga kebersihan Kota Ambon dengan melaporkan lokasi sampah ilegal di sekitar Anda.</p>
            <div class="cta-btns">
                <a href="{{ route('masyarakat.laporan.create') }}" class="btn-hw"><i class="fas fa-camera"></i>Buat Laporan</a>
                <a href="{{ route('map.index') }}" class="btn-hg"><i class="fas fa-map-marked-alt"></i>Lihat Peta</a>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer" id="kontak">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <div class="footer-brand"><i class="fas fa-leaf"></i>SIPEDULI</div>
                <p class="footer-about">Sistem Pelaporan dan Monitoring Tempat Sampah Ilegal berbasis Sistem Informasi Geografis (SIG) untuk Kota Ambon.</p>
                <div class="footer-socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h5>Menu</h5>
                <ul class="footer-links">
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#">Peta</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Bantuan</h5>
                <ul class="footer-links">
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Panduan</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Kontak</h5>
                <ul class="footer-links f-contact">
                    <li><i class="fas fa-map-marker-alt"></i><span>Kota Ambon, Maluku</span></li>
                    <li><i class="fas fa-phone"></i><span>0812-3456-7890</span></li>
                    <li><i class="fas fa-envelope"></i><span>info@sipeduli.com</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <span id="yr"></span> SIPEDULI. All rights reserved.</p>
            <p>Developed by <a href="#">Benino Jeanderson Koupun dan Yanti Comel</a></p>
        </div>
    </div>
</footer>

<script>
    document.getElementById('yr').textContent = new Date().getFullYear();

    // Navbar scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Mobile menu
    const navToggle  = document.getElementById('navToggle');
    const mobileNav  = document.getElementById('mobileNav');
    const mobileClose = document.getElementById('mobileClose');
    navToggle.addEventListener('click', () => mobileNav.classList.add('open'));
    mobileClose.addEventListener('click', () => mobileNav.classList.remove('open'));
    mobileNav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mobileNav.classList.remove('open')));

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const t = document.querySelector(a.getAttribute('href'));
            if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
        });
    });

    // Scroll-reveal
    const io = new IntersectionObserver(entries => {
        entries.forEach(el => {
            if (el.isIntersecting) {
                el.target.style.opacity = '1';
                el.target.style.transform = 'translateY(0)';
                io.unobserve(el.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.feat-card, .stat-card, .about-item').forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = `opacity .4s ${i * 0.06}s ease, transform .4s ${i * 0.06}s ease`;
        io.observe(el);
    });
</script>
</body>
</html>
