<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0c4a26">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_tbm.png') }}">
    <title>@yield('title', 'TBM Bale Aksara — Yayasan Madania Universal Nusantara')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       HEADER — Single elegant navbar
       ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    .app-header {
        position: sticky;
        top: 0;
        z-index: 1030;
        /* Gradient horizontal hijau emerald */
        background: linear-gradient(100deg, #0c4a26 0%, #15803d 45%, #16a34a 100%);
        box-shadow: 0 4px 24px rgba(12, 74, 38, 0.30);
        /* Dekorasi grain/noise halus agar tidak flat */
        isolation: isolate;
    }

    /* Noise overlay dekoratif */
    .app-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix type='saturate' values='0'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E");
        pointer-events: none;
        border-radius: inherit;
    }

    /* Dekorasi lingkaran blur kanan atas */
    .app-header::after {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 160px; height: 160px;
        background: radial-gradient(circle, rgba(134,239,172,.20) 0%, transparent 70%);
        pointer-events: none;
    }

    .app-header__inner {
        display: flex;
        align-items: center;
        height: 66px;
        padding: 0 1.5rem;
        gap: 0;
        position: relative;
    }

    /* ── Brand ── */
    .hdr-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        flex-shrink: 0;
        margin-right: 2rem;
    }
    .hdr-brand__logo-wrap {
        width: 38px;
        height: 38px;
        background: #ffffff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3px;
        box-shadow: 0 4px 10px rgba(12, 74, 38, 0.15);
        transition: transform .2s ease;
    }
    .hdr-brand:hover .hdr-brand__logo-wrap {
        transform: scale(1.05);
    }
    .hdr-brand__logo {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    .footer-logo-wrap {
        width: 36px;
        height: 36px;
        background: #ffffff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3px;
        box-shadow: 0 4px 8px rgba(12, 74, 38, 0.15);
        margin-right: 4px;
        transition: transform .2s ease;
    }
    .footer-logo-wrap:hover {
        transform: scale(1.05);
    }
    .footer-logo {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .hdr-brand__name {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.15rem;
        color: #ffffff;
        line-height: 1.15;
        letter-spacing: -.01em;
        white-space: nowrap;
    }
    .hdr-brand__sub {
        display: block;
        font-size: 0.6rem;
        font-weight: 400;
        color: rgba(255,255,255,.55);
        letter-spacing: .03em;
    }

    /* Separator tipis vertikal */
    .hdr-sep {
        width: 1px; height: 28px;
        background: rgba(255,255,255,.18);
        flex-shrink: 0;
        margin: 0 1.25rem;
    }

    /* ── Nav Links ── */
    .hdr-nav {
        display: flex;
        align-items: center;
        gap: 2px;
        flex: 1;
        /* JANGAN overflow:hidden/auto — akan memotong dropdown panel */
        overflow: visible;
        position: static;
    }

    .hdr-nav__link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: rgba(255,255,255,.75);
        text-decoration: none;
        white-space: nowrap;
        transition: background .18s, color .18s;
        position: relative;
    }
    .hdr-nav__link i { font-size: 12px; flex-shrink: 0; }

    .hdr-nav__link:hover {
        color: #ffffff;
        background: rgba(255,255,255,.12);
    }
    .hdr-nav__link.active {
        color: #ffffff;
        background: rgba(255,255,255,.18);
        font-weight: 700;
    }
    /* Pill indikator di bawah link aktif */
    .hdr-nav__link.active::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 50%; transform: translateX(-50%);
        width: 20px; height: 3px;
        background: #86efac;
        border-radius: 3px;
    }

    /* Sembunyikan caret bawaan Bootstrap (kita pakai chevron sendiri) */
    .hdr-nav__link.dropdown-toggle::after,
    .hdr-user.dropdown-toggle::after { display: none !important; }

    /* Dropdown dalam navbar */
    .hdr-dropdown .dropdown-menu {
        background: #ffffff;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 12px 36px rgba(12,74,38,.16), 0 2px 8px rgba(0,0,0,.06);
        padding: 6px;
        min-width: 200px;
        margin-top: 6px !important;
    }
    .hdr-dropdown-item {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 8px 12px;
        border-radius: 9px;
        color: #334155;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: background .14s, color .14s;
        cursor: pointer;
        border: 0;
        width: 100%;
        background: none;
        font-family: 'Inter', sans-serif;
    }
    .hdr-dropdown-item i {
        font-size: 12px;
        color: #15803d;
        width: 15px;
        text-align: center;
        flex-shrink: 0;
    }
    .hdr-dropdown-item:hover { background: #f0fdf4; color: #15803d; }
    .hdr-dropdown-item.active-item { background: #dcfce7; color: #0f5c2c; font-weight: 700; }
    .hdr-dropdown-item.active-item i { color: #0f5c2c; }

    /* ── User Pill (kanan) ── */
    .hdr-user {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 13px 5px 5px;
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        border: 1.5px solid rgba(255,255,255,.20);
        cursor: pointer;
        text-decoration: none;
        transition: background .18s, border-color .18s;
        flex-shrink: 0;
    }
    .hdr-user:hover {
        background: rgba(255,255,255,.20);
        border-color: rgba(255,255,255,.35);
    }
    .hdr-user__avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #bbf7d0, #4ade80);
        color: #0f5c2c;
        font-size: 0.78rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .hdr-user__name {
        font-size: 0.78rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
    }
    .hdr-user__role {
        font-size: 0.62rem;
        color: rgba(255,255,255,.60);
        font-weight: 400;
    }
    .hdr-user__chevron {
        font-size: 9px;
        color: rgba(255,255,255,.50);
        margin-left: 2px;
    }

    /* User dropdown khusus */
    .hdr-user-menu {
        background: #fff;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 12px 36px rgba(12,74,38,.16);
        padding: 6px;
        min-width: 210px;
        margin-top: 8px !important;
    }
    .hdr-user-menu__head {
        padding: 10px 12px 8px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 4px;
    }
    .hdr-user-menu__fullname {
        font-size: .875rem; font-weight: 700; color: #0f172a;
    }
    .hdr-user-menu__handle {
        font-size: .7rem; color: #64748b;
    }

    /* ── Mobile Toggle ── */
    .hdr-toggler {
        display: none;
        background: rgba(255,255,255,.12);
        border: 1.5px solid rgba(255,255,255,.20);
        color: #ffffff;
        border-radius: 10px;
        width: 38px; height: 38px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        flex-shrink: 0;
        transition: background .18s;
    }
    .hdr-toggler:hover { background: rgba(255,255,255,.20); }

    /* ── Mobile Slide Menu ── */
    .hdr-mobile-menu {
        display: none;
        background: #ffffff;
        border-top: 1px solid rgba(21,128,61,.10);
        padding: 8px 12px 14px;
        max-height: 80vh;
        overflow-y: auto;
    }
    .hdr-mobile-menu.open { display: block; }

    .mob-section {
        font-size: .64rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .08em;
        color: #94a3b8;
        padding: 8px 8px 3px;
    }
    .mob-link {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 10px;
        border-radius: 9px;
        color: #334155;
        text-decoration: none;
        font-size: .83rem; font-weight: 500;
        transition: background .14s, color .14s;
    }
    .mob-link i { font-size: 13px; color: #15803d; width: 16px; text-align: center; }
    .mob-link:hover, .mob-link.active { background: #f0fdf4; color: #15803d; }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       PAGE CONTENT
       ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    .app-main {
        flex: 1;
        max-width: 1440px;
        width: 100%;
        margin: 0 auto;
        padding: 1.75rem 1.75rem 0;
        animation: fadeInUp .3s ease-out;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.25rem;
        border-bottom: 1.5px solid rgba(21,128,61,.08);
    }
    .page-header__brand-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    .page-header__title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.6rem; font-weight: 800;
        color: #0f172a; margin: 0;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .page-header__title::before {
        content: '';
        display: inline-block;
        width: 4px;
        height: 1.45rem;
        background: linear-gradient(135deg, #15803d 0%, #166534 100%);
        border-radius: 99px;
    }
    .page-header__subtitle {
        font-size: 0.8rem;
        color: #64748b;
        margin: 0.35rem 0 0 0.75rem;
        font-weight: 500;
    }
    .page-header__actions { display: flex; gap: .5rem; flex-wrap: wrap; align-items: center; }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       FOOTER
       ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    .app-footer {
        margin-top: 3rem;
        background: linear-gradient(135deg, #0c4a26 0%, #15803d 55%, #166534 100%);
        color: rgba(255,255,255,.82);
        padding: 2.25rem 1.75rem 1.25rem;
        position: relative;
        overflow: hidden;
    }
    .app-footer::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 240px; height: 240px;
        background: radial-gradient(circle, rgba(74,222,128,.14) 0%, transparent 70%);
        pointer-events: none;
    }
    .app-footer__inner  { max-width: 1440px; margin: 0 auto; position: relative; }
    .app-footer__grid   { display: grid; grid-template-columns: 1.8fr 1fr 1fr; gap: 2.5rem; }
    .app-footer__brand  { font-family: 'Plus Jakarta Sans',sans-serif; font-size: 1.1rem; font-weight: 800; color:#fff; }
    .app-footer__tag    { font-size:.74rem; color:rgba(255,255,255,.55); line-height:1.6; margin: .3rem 0 .9rem; }
    .app-footer__badge  {
        display:inline-flex; align-items:center; gap:5px;
        background:rgba(255,255,255,.10); border:1px solid rgba(255,255,255,.16);
        border-radius:20px; padding:3px 10px;
        font-size:.67rem; font-weight:600; color:rgba(255,255,255,.8);
    }
    .app-footer__head   { font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:.09em; color:rgba(255,255,255,.38); margin-bottom:.75rem; }
    .app-footer__link   {
        display:flex; align-items:center; gap:7px;
        font-size:.79rem; color:rgba(255,255,255,.70);
        text-decoration:none; padding:3px 0;
        transition:color .18s, transform .15s;
    }
    .app-footer__link i { font-size:10px; color:#4ade80; width:12px; }
    .app-footer__link:hover { color:#86efac; transform:translateX(4px); }
    .app-footer__info   { display:flex; align-items:flex-start; gap:9px; font-size:.77rem; color:rgba(255,255,255,.65); margin-bottom:.5rem; line-height:1.45; }
    .app-footer__info i { color:#4ade80; font-size:.7rem; margin-top:2px; flex-shrink:0; }
    .app-footer__bottom {
        margin-top:1.75rem; padding-top:1rem;
        border-top:1px solid rgba(255,255,255,.09);
        display:flex; align-items:center; justify-content:space-between;
        font-size:.69rem; color:rgba(255,255,255,.35);
        flex-wrap:wrap; gap:.5rem;
    }

    /* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
       RESPONSIVE
       ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    @media (max-width: 991.98px) {
        .hdr-nav     { display: none !important; }
        .hdr-sep     { display: none; }
        .hdr-toggler { display: inline-flex; }
        .hdr-user__name, .hdr-user__role, .hdr-user__chevron { display: none; }
        .hdr-user { padding: 4px; border-radius: 50%; }
        .app-footer__grid { grid-template-columns: 1fr; gap: 1.5rem; }
        .app-footer__bottom { justify-content: center; text-align: center; }
    }
    @media (max-width: 767.98px) {
        .app-main { padding: 1.25rem 1rem 0; }
        .page-header { flex-direction: column; align-items: flex-start; }
        .page-header__actions { width: 100%; }
        .page-header__actions > .btn { flex: 1 1 auto; }
        .page-header__subtitle { line-height: 1.5; }
        .table-responsive { -webkit-overflow-scrolling: touch; }
        .table-responsive > .table { min-width: 600px; }
        .form-control, .form-select { font-size: 16px; }
        .btn { min-height: 40px; }
    }
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(10px); }
        to   { opacity:1; transform:translateY(0); }
    }
    </style>
    @yield('styles')
</head>
<body>

<!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
     APP HEADER
     ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->
<header class="app-header" id="appHeader">
    <div class="app-header__inner">

        <!-- Brand -->
        <a href="{{ route('dashboard') }}" class="hdr-brand">
            <div class="hdr-brand__logo-wrap">
                <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo TBM" class="hdr-brand__logo" style="border-radius: 22%;">
            </div>
            <div>
                <span class="hdr-brand__name">
                    TBM Bale Aksara
                    <span class="hdr-brand__sub">Yayasan Madania Universal Nusantara</span>
                </span>
            </div>
        </a>

        <div class="hdr-sep d-none d-lg-block"></div>

        <!-- Nav Links (desktop) -->
        <nav class="hdr-nav d-none d-lg-flex" aria-label="Navigasi">

            <a href="{{ route('dashboard') }}"
               class="hdr-nav__link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Beranda
            </a>

            <!-- Master Data -->
            <div class="dropdown hdr-dropdown">
                <a href="#" class="hdr-nav__link dropdown-toggle {{ Request::routeIs('books.*','members.*','genres.*','racks.*') ? 'active' : '' }}"
                   data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                    <i class="fa-solid fa-layer-group"></i> Master Data
                    <i class="fa-solid fa-chevron-down" style="font-size:8px;margin-left:1px;"></i>
                </a>
                <ul class="dropdown-menu" style="border-radius:14px;border:0;padding:6px;box-shadow:0 12px 36px rgba(12,74,38,.16);min-width:200px;">
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('books.index') ? 'active-item' : '' }}" href="{{ route('books.index') }}">
                        <i class="fa-solid fa-book"></i> Data Buku
                    </a></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('books.print-barcode-menu') ? 'active-item' : '' }}" href="{{ route('books.print-barcode-menu') }}">
                        <i class="fa-solid fa-print"></i> Cetak Label Buku
                    </a></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('members.*') ? 'active-item' : '' }}" href="{{ route('members.index') }}">
                        <i class="fa-solid fa-users"></i> Data Anggota
                    </a></li>
                    @if(Auth::user()->isAdmin())
                    <li><hr class="dropdown-divider my-1 mx-2"></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('genres.*') ? 'active-item' : '' }}" href="{{ route('genres.index') }}">
                        <i class="fa-solid fa-tags"></i> Genre Buku
                    </a></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('racks.*') ? 'active-item' : '' }}" href="{{ route('racks.index') }}">
                        <i class="fa-solid fa-border-all"></i> Rak Buku
                    </a></li>
                    @endif
                </ul>
            </div>

            <!-- Transaksi -->
            <div class="dropdown hdr-dropdown">
                <a href="#" class="hdr-nav__link dropdown-toggle {{ Request::routeIs('borrowings.*','returns.*') ? 'active' : '' }}"
                   data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i> Transaksi
                    <i class="fa-solid fa-chevron-down" style="font-size:8px;margin-left:1px;"></i>
                </a>
                <ul class="dropdown-menu" style="border-radius:14px;border:0;padding:6px;box-shadow:0 12px 36px rgba(12,74,38,.16);">
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('borrowings.*') ? 'active-item' : '' }}" href="{{ route('borrowings.index') }}">
                        <i class="fa-solid fa-right-from-bracket"></i> Peminjaman
                    </a></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('returns.*') ? 'active-item' : '' }}" href="{{ route('returns.index') }}">
                        <i class="fa-solid fa-rotate-left"></i> Pengembalian
                    </a></li>
                </ul>
            </div>

            <!-- Laporan -->
            <a href="{{ route('reports.index') }}"
               class="hdr-nav__link {{ Request::routeIs('reports.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-bar"></i> Laporan
            </a>

            @if(Auth::user()->isAdmin())
            <!-- Admin -->
            <div class="dropdown hdr-dropdown">
                <a href="#" class="hdr-nav__link dropdown-toggle {{ Request::routeIs('users.*','settings.*','backup.*','logs.*') ? 'active' : '' }}"
                   data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                    <i class="fa-solid fa-shield-halved"></i> Admin
                    <i class="fa-solid fa-chevron-down" style="font-size:8px;margin-left:1px;"></i>
                </a>
                <ul class="dropdown-menu" style="border-radius:14px;border:0;padding:6px;box-shadow:0 12px 36px rgba(12,74,38,.16);">
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('users.*') ? 'active-item' : '' }}" href="{{ route('users.index') }}">
                        <i class="fa-solid fa-user-gear"></i> Kelola Petugas
                    </a></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('settings.*') ? 'active-item' : '' }}" href="{{ route('settings.index') }}">
                        <i class="fa-solid fa-gear"></i> Pengaturan
                    </a></li>

                    <li><a class="hdr-dropdown-item {{ Request::routeIs('backup.*') ? 'active-item' : '' }}" href="{{ route('backup.index') }}">
                        <i class="fa-solid fa-database"></i> Backup & Restore
                    </a></li>
                    <li><a class="hdr-dropdown-item {{ Request::routeIs('logs.index') ? 'active-item' : '' }}" href="{{ route('logs.index') }}">
                        <i class="fa-solid fa-receipt"></i> Log Aktivitas
                    </a></li>
                </ul>
            </div>
            @endif
        </nav>

        <!-- Spacer -->
        <div style="flex:1;"></div>

        <!-- Right: User dropdown -->
        <div class="dropdown" style="margin-left:.75rem;">
            <a href="#" class="hdr-user dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                <div class="hdr-user__avatar">{{ substr(Auth::user()->nama, 0, 1) }}</div>
                <div class="d-none d-sm-block">
                    <div class="hdr-user__name">{{ Auth::user()->nama }}</div>
                    <div class="hdr-user__role">{{ Auth::user()->role->nama ?? 'Petugas' }}</div>
                </div>
                <i class="fa-solid fa-chevron-down hdr-user__chevron d-none d-sm-inline-block"></i>
            </a>
            <ul class="dropdown-menu hdr-user-menu dropdown-menu-end">
                <li>
                    <div class="hdr-user-menu__head">
                        <div class="hdr-user-menu__fullname">{{ Auth::user()->nama }}</div>
                        <div class="hdr-user-menu__handle">&#64;{{ Auth::user()->username }}</div>
                        <span class="badge mt-1" style="background:#dcfce7;color:#15803d;font-size:.62rem;font-weight:600;">
                            {{ Auth::user()->role->nama ?? 'Petugas' }}
                        </span>
                    </div>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="hdr-dropdown-item" style="color:#dc2626;">
                            <i class="fa-solid fa-right-from-bracket" style="color:#dc2626;"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Mobile Hamburger -->
        <button class="hdr-toggler" id="hdrToggler" onclick="toggleHdrMenu()" aria-label="Toggle Menu" style="margin-left:.75rem;">
            <i class="fa-solid fa-bars" id="hdrTogglerIcon"></i>
        </button>

    </div>

    <!-- Mobile Menu -->
    <div class="hdr-mobile-menu" id="hdrMobileMenu">
        <div class="mob-section">Umum</div>
        <a href="{{ route('dashboard') }}" class="mob-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i> Beranda
        </a>

        <div class="mob-section">Master Data</div>
        <a href="{{ route('books.index') }}" class="mob-link {{ Request::routeIs('books.index') ? 'active' : '' }}">
            <i class="fa-solid fa-book"></i> Data Buku
        </a>
        <a href="{{ route('books.print-barcode-menu') }}" class="mob-link {{ Request::routeIs('books.print-barcode-menu') ? 'active' : '' }}">
            <i class="fa-solid fa-print"></i> Cetak Label Buku
        </a>
        <a href="{{ route('members.index') }}" class="mob-link {{ Request::routeIs('members.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Data Anggota
        </a>
        @if(Auth::user()->isAdmin())
        <a href="{{ route('genres.index') }}" class="mob-link {{ Request::routeIs('genres.*') ? 'active' : '' }}">
            <i class="fa-solid fa-tags"></i> Genre Buku
        </a>
        <a href="{{ route('racks.index') }}" class="mob-link {{ Request::routeIs('racks.*') ? 'active' : '' }}">
            <i class="fa-solid fa-border-all"></i> Rak Buku
        </a>
        @endif

        <div class="mob-section">Transaksi</div>
        <a href="{{ route('borrowings.index') }}" class="mob-link {{ Request::routeIs('borrowings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-right-from-bracket"></i> Peminjaman
        </a>
        <a href="{{ route('returns.index') }}" class="mob-link {{ Request::routeIs('returns.*') ? 'active' : '' }}">
            <i class="fa-solid fa-rotate-left"></i> Pengembalian
        </a>

        <div class="mob-section">Laporan</div>
        <a href="{{ route('reports.index') }}" class="mob-link {{ Request::routeIs('reports.*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-bar"></i> Laporan
        </a>

        @if(Auth::user()->isAdmin())
        <div class="mob-section">Admin</div>
        <a href="{{ route('users.index') }}" class="mob-link {{ Request::routeIs('users.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-gear"></i> Kelola Petugas
        </a>
        <a href="{{ route('settings.index') }}" class="mob-link {{ Request::routeIs('settings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-gear"></i> Pengaturan
        </a>

        <a href="{{ route('backup.index') }}" class="mob-link {{ Request::routeIs('backup.*') ? 'active' : '' }}">
            <i class="fa-solid fa-database"></i> Backup & Restore
        </a>
        <a href="{{ route('logs.index') }}" class="mob-link {{ Request::routeIs('logs.index') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i> Log Aktivitas
        </a>
        @endif

        <div class="mob-section">Akun</div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="mob-link w-100 border-0 text-danger" style="background:none;cursor:pointer;color:#dc2626!important;">
                <i class="fa-solid fa-right-from-bracket" style="color:#dc2626;"></i> Logout
            </button>
        </form>
    </div>
</header>

<!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
     MAIN CONTENT
     ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->
<main class="app-main" id="appMain">

    @hasSection('page_title')
    <div class="page-header">
        <div class="page-header__brand-wrap">
            <h1 class="page-header__title">@yield('page_title')</h1>
            <p class="page-header__subtitle">@yield('page_subtitle', 'Taman Baca Masyarakat Bale Aksara — Pengelolaan Katalog & Sirkulasi')</p>
        </div>
        <div class="page-header__actions">@yield('page_actions')</div>
    </div>
    @endif

    @yield('content')

</main>

<!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
     FOOTER
     ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->
<footer class="app-footer">
    <div class="app-footer__inner">
        <div class="app-footer__grid">

            <!-- Brand -->
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="footer-logo-wrap">
                        <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo" class="footer-logo" style="border-radius: 22%;">
                    </div>
                    <div class="app-footer__brand">TBM Bale Aksara</div>
                </div>
                <p class="app-footer__tag">
                    Taman Baca Masyarakat di bawah naungan<br>
                    <strong style="color:rgba(255,255,255,.72);">Yayasan Madania Universal Nusantara</strong><br>
                    Membuka Jendela Dunia, Mencerdaskan Bangsa.
                </p>
                <span class="app-footer__badge">
                    <i class="fa-solid fa-circle-check" style="color:#4ade80;font-size:9px;"></i>
                    Sistem Informasi v1.0
                </span>
            </div>

            <!-- Navigasi -->
            <div>
                <div class="app-footer__head">Navigasi</div>
                <a href="{{ route('dashboard') }}" class="app-footer__link"><i class="fa-solid fa-house"></i> Beranda</a>
                <a href="{{ route('books.index') }}" class="app-footer__link"><i class="fa-solid fa-book"></i> Katalog Buku</a>
                <a href="{{ route('members.index') }}" class="app-footer__link"><i class="fa-solid fa-users"></i> Data Anggota</a>
                <a href="{{ route('borrowings.index') }}" class="app-footer__link"><i class="fa-solid fa-right-from-bracket"></i> Peminjaman</a>
                <a href="{{ route('returns.index') }}" class="app-footer__link"><i class="fa-solid fa-rotate-left"></i> Pengembalian</a>
                <a href="{{ route('reports.index') }}" class="app-footer__link"><i class="fa-solid fa-chart-bar"></i> Laporan</a>
            </div>

            <!-- Kontak -->
            <div>
                <div class="app-footer__head">Informasi TBM</div>
                <div class="app-footer__info">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Dusun Sukasirna RT/RW 005/003 Desa Bungur Raya, Kec. Langkaplancar, Kab. Pangandaran</span>
                </div>
                <div class="app-footer__info">
                    <i class="fa-solid fa-clock"></i>
                    <span>Senin – Jumat: 08.00 – 16.00 WIB<br>Sabtu: 09.00 – 14.00 WIB</span>
                </div>
                <div class="app-footer__info">
                    <i class="fa-solid fa-phone"></i>
                    <span>082295291118</span>
                </div>
                <div class="app-footer__info">
                    <i class="fa-solid fa-envelope"></i>
                    <span>tbm.baleaksara@gmail.com</span>
                </div>
            </div>
        </div>

        <div class="app-footer__bottom">
            <span>&copy; {{ date('Y') }} TBM Bale Aksara &mdash; Yayasan Madania Universal Nusantara</span>
            <span>Sistem Informasi TBM &middot; Dikelola oleh Tim TBM <i class="fa-solid fa-heart" style="color:#f87171;font-size:9px;"></i></span>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleHdrMenu() {
    const menu = document.getElementById('hdrMobileMenu');
    const icon = document.getElementById('hdrTogglerIcon');
    menu.classList.toggle('open');
    icon.className = menu.classList.contains('open') ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
}

document.addEventListener("DOMContentLoaded", function () {
    const appMain = document.getElementById('appMain');
    if (appMain) {
        appMain.addEventListener('animationend', function() {
            appMain.style.animation = 'none';
        }, { once: true });
    }
});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success', title: 'Berhasil!',
    text: "{{ session('success') }}",
    timer: 3000, showConfirmButton: false,
    background: '#ffffff',
    customClass: { popup: 'rounded-4 shadow' }
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error', title: 'Gagal!',
    text: "{{ session('error') }}",
    confirmButtonColor: '#15803d',
    background: '#ffffff',
    customClass: { popup: 'rounded-4 shadow' }
});
</script>
@endif

<script>
document.addEventListener("DOMContentLoaded", function () {
    const ajaxForms = document.querySelectorAll('.ajax-search-form');
    ajaxForms.forEach(form => {
        const tableContainer = document.querySelector('.table-responsive');
        if (!tableContainer) return;

        let debounceTimer;

        const submitFormAjax = () => {
            const fd = new FormData(form);
            const qs = new URLSearchParams(fd).toString();
            const url = `${form.getAttribute('action') || window.location.pathname}?${qs}`;

            // Removed opacity = '.4' to prevent flickering during fast AJAX search reloads

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newTable = doc.querySelector('.table-responsive');
                    const newFoot  = doc.querySelector('.card-footer');

                    if (newTable) tableContainer.innerHTML = newTable.innerHTML;

                    const foot = document.querySelector('.card-footer');
                    if (foot) {
                        foot.innerHTML = newFoot ? newFoot.innerHTML : '';
                        foot.style.display = newFoot ? '' : 'none';
                    }

                    window.history.pushState({}, '', url);
                    bindPaginationLinks();
                })
                .catch(() => {});
        };

        const bindPaginationLinks = () => {
            document.querySelectorAll('.pagination a').forEach(link => {
                link.addEventListener('click', e => {
                    e.preventDefault();
                    const page = new URL(link.href, location.origin).searchParams.get('page');
                    let pi = form.querySelector('input[name="page"]');
                    if (!pi) {
                        pi = Object.assign(document.createElement('input'), { type:'hidden', name:'page' });
                        form.appendChild(pi);
                    }
                    pi.value = page;
                    submitFormAjax();
                });
            });
        };

        form.querySelectorAll('input[type="text"],input[type="search"]').forEach(inp => {
            inp.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    const pi = form.querySelector('input[name="page"]');
                    if (pi) pi.value = '1';
                    submitFormAjax();
                }, 300);
            });
        });

        form.querySelectorAll('select').forEach(sel => {
            sel.addEventListener('change', () => {
                const pi = form.querySelector('input[name="page"]');
                if (pi) pi.value = '1';
                submitFormAjax();
            });
        });

        form.addEventListener('submit', e => { e.preventDefault(); submitFormAjax(); });
        bindPaginationLinks();
    });

    // Global Event Delegation for Delete Confirmation
    document.addEventListener('click', function(e) {
        const btnDelete = e.target.closest('.btn-delete');
        if (btnDelete) {
            e.preventDefault();
            const form = btnDelete.closest('form');
            if (!form) return;
            
            const msg = btnDelete.getAttribute('data-confirm-text') || 
                        btnDelete.title || 
                        "Data ini akan dihapus permanen dari sistem!";
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4 shadow'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    });
});
</script>

@yield('scripts')
</body>
</html>
