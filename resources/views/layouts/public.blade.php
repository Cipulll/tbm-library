<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Jelajahi koleksi buku Taman Baca Masyarakat Bale Aksara.')">
    <meta name="theme-color" content="#0d3d2c">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="TBM Bale Aksara">
    <meta property="og:title" content="@yield('title', 'TBM Bale Aksara')">
    <meta property="og:description" content="@yield('meta_description', 'Jelajahi koleksi buku Taman Baca Masyarakat Bale Aksara.')">
    <meta property="og:image" content="{{ asset('images/logo_tbm.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_tbm.png') }}">
    <title>@yield('title', 'TBM Bale Aksara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --green: #17834b;
            --green-dark: #0d3d2c;
            --green-deep: #092d22;
            --green-soft: #e8f2e7;
            --ink: #17251d;
            --muted: #68766d;
            --cream: #f8f8f2;
            --gold: #eab96d;
            --line: #e6e9df;
            --serif: Georgia, 'Times New Roman', serif;
        }
        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--cream);
            color: var(--ink);
            font-family: Inter, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, h5, .brand { font-family: 'Plus Jakarta Sans', sans-serif; }
        .public-nav {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255,255,250,.94);
            border-bottom: 1px solid rgba(230,233,223,.85);
            backdrop-filter: blur(16px);
        }
        .public-nav .container { min-height: 76px; }
        .brand { color: var(--green-dark); font-weight: 800; text-decoration: none; letter-spacing: -.04em; }
        .brand img { width: 44px; height: 44px; object-fit: contain; }
        .brand__copy { display: grid; line-height: 1.12; }
        .brand__copy small { margin-top: 4px; color: #768178; font: 500 .59rem Inter, sans-serif; letter-spacing: .01em; }
        .public-nav .nav-link { position: relative; padding: .7rem .85rem !important; color: #58675e; font-size: .86rem; font-weight: 600; }
        .public-nav .nav-link::after { position: absolute; right: .85rem; bottom: .4rem; left: .85rem; height: 2px; content: ''; background: var(--green); transform: scaleX(0); transform-origin: left; transition: transform .2s ease; }
        .public-nav .nav-link:hover, .public-nav .nav-link.active { color: var(--green-dark); }
        .public-nav .nav-link:hover::after, .public-nav .nav-link.active::after { transform: scaleX(1); }
        .navbar-toggler { border: 0; box-shadow: none !important; color: var(--green-dark); }
        .btn-green { background: var(--green); border-color: var(--green); color: #fff; }
        .btn-green:hover { background: var(--green-dark); border-color: var(--green-dark); color: #fff; transform: translateY(-1px); }
        .btn-cream { background: #f7eddc; border-color: #f7eddc; color: var(--green-dark); }
        .btn-cream:hover { background: #f1e0c3; border-color: #f1e0c3; color: var(--green-deep); }
        .eyebrow { display: inline-flex; align-items: center; gap: .55rem; color: var(--green); font-size: .7rem; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; }
        .eyebrow::before { width: 23px; height: 1px; content: ''; background: currentColor; }
        .home-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 85% 15%, rgba(234,185,109,.13), transparent 25%),
                linear-gradient(112deg, #0a3024 0%, #104b34 58%, #1b6440 100%);
            color: #fff;
        }
        .home-hero::before, .home-hero::after { position: absolute; z-index: -1; content: ''; pointer-events: none; }
        .home-hero::before {
            inset: 0;
            opacity: .14;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 160 160' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.16'/%3E%3C/svg%3E");
        }
        .home-hero::after { width: 510px; height: 510px; top: -300px; right: -100px; border: 1px solid rgba(255,255,255,.12); border-radius: 50%; box-shadow: 0 0 0 52px rgba(255,255,255,.025), 0 0 0 105px rgba(255,255,255,.02); }
        .home-hero__inner { min-height: 550px; padding-top: clamp(4.2rem, 8vw, 7rem); padding-bottom: clamp(4rem, 7vw, 6rem); }
        .home-hero__copy { position: relative; z-index: 1; max-width: 620px; }
        .home-hero__kicker { display: inline-flex; align-items: center; gap: .6rem; padding: .55rem .85rem; border: 1px solid rgba(255,255,255,.2); border-radius: 999px; background: rgba(255,255,255,.07); color: #edf5e8; font-size: .76rem; font-weight: 600; }
        .home-hero__kicker i { color: var(--gold); }
        .home-hero h1 { margin-top: 1.45rem; color: #fff; font-family: var(--serif); font-size: clamp(3rem, 5.5vw, 5.25rem); font-weight: 500; letter-spacing: -.055em; line-height: .99; }
        .home-hero h1 em { color: #e8c68e; font-weight: 400; }
        .home-hero__description { max-width: 475px; margin: 1.3rem 0 1.8rem; color: rgba(245,248,241,.76); font-size: 1rem; line-height: 1.8; }
        .home-hero__buttons .btn { padding: .85rem 1.25rem; font-size: .86rem; font-weight: 700; }
        .home-hero__visual { position: relative; min-height: 385px; }
        .hero-art { position: absolute; top: 50%; left: 50%; width: min(100%, 430px); aspect-ratio: 1; transform: translate(-45%,-50%); }
        .hero-art__halo { position: absolute; inset: 7%; border: 1px solid rgba(244,232,206,.22); border-radius: 50%; box-shadow: 0 0 0 34px rgba(255,255,255,.025), 0 0 0 70px rgba(255,255,255,.018); }
        .hero-art__sun { position: absolute; top: 9%; right: 12%; width: 85px; aspect-ratio: 1; border-radius: 50%; background: linear-gradient(145deg,#f5d69f,#dba45e); box-shadow: 0 0 60px rgba(234,185,109,.27); }
        .hero-art__book { position: absolute; top: 20%; left: 27%; display: flex; align-items: flex-end; justify-content: center; width: 48%; height: 61%; padding: 1.2rem; border: 1px solid rgba(255,255,255,.32); border-radius: 8px 15px 15px 8px; background: linear-gradient(145deg,#f5dfb8,#c99a63); box-shadow: 22px 26px 52px rgba(0,0,0,.24), inset 10px 0 12px rgba(99,64,28,.13); color: var(--green-dark); transform: rotate(-8deg); }
        .hero-art__book::before { position: absolute; top: 0; bottom: 0; left: 13px; width: 1px; content: ''; background: rgba(62,48,30,.19); }
        .hero-art__book-mark { position: absolute; top: 17%; left: 50%; display: grid; width: 72px; height: 72px; place-items: center; border: 1px solid rgba(13,61,44,.3); border-radius: 50%; font-size: 1.5rem; transform: translateX(-50%); }
        .hero-art__book-copy { width: 100%; text-align: center; }
        .hero-art__book-copy small { display: block; font-size: .55rem; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; }
        .hero-art__book-copy strong { display: block; margin-top: .35rem; font-family: var(--serif); font-size: clamp(1.1rem, 2vw, 1.65rem); line-height: 1; }
        .hero-art__book-copy span { display: block; margin-top: .5rem; font-size: .53rem; letter-spacing: .12em; text-transform: uppercase; }
        .hero-note { position: absolute; z-index: 1; display: flex; align-items: center; gap: .65rem; padding: .75rem .9rem; border: 1px solid rgba(255,255,255,.17); border-radius: 14px; background: rgba(9,45,34,.72); box-shadow: 0 12px 30px rgba(0,0,0,.13); color: #fff; backdrop-filter: blur(12px); }
        .hero-note i { color: #eac585; }
        .hero-note small { display: block; color: rgba(255,255,255,.63); font-size: .64rem; }
        .hero-note strong { display: block; font-size: .74rem; }
        .hero-note--top { top: 14%; right: 0; }
        .hero-note--bottom { bottom: 13%; left: 0; }
        .home-stats { position: relative; z-index: 2; margin-top: -1.6rem; }
        .stats-panel { display: grid; grid-template-columns: repeat(3,1fr); overflow: hidden; border: 1px solid var(--line); border-radius: 18px; background: #fffdfa; box-shadow: 0 16px 40px rgba(31,54,34,.08); }
        .stat-item { display: flex; align-items: center; gap: .9rem; padding: 1.2rem clamp(.8rem,2.4vw,2rem); }
        .stat-item + .stat-item { border-left: 1px solid var(--line); }
        .stat-item__icon { display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border-radius: 13px; background: var(--green-soft); color: var(--green); }
        .stat-item strong { display: block; color: var(--green-dark); font-family: 'Plus Jakarta Sans',sans-serif; font-size: 1.15rem; line-height: 1.1; }
        .stat-item span { display: block; margin-top: .25rem; color: var(--muted); font-size: .72rem; }
        .section-space { padding-top: clamp(4rem,7vw,6.1rem); padding-bottom: clamp(4rem,7vw,6.1rem); }
        .section-heading { max-width: 550px; }
        .section-heading h2 { margin: .55rem 0 .65rem; color: var(--green-dark); font-family: var(--serif); font-size: clamp(2.15rem,4vw,3rem); letter-spacing: -.045em; line-height: 1.08; }
        .section-heading p { color: var(--muted); line-height: 1.75; }
        .section-link { display: inline-flex; align-items: center; gap: .6rem; color: var(--green); font-size: .84rem; font-weight: 700; text-decoration: none; }
        .section-link i { transition: transform .2s ease; }
        .section-link:hover { color: var(--green-dark); }
        .section-link:hover i { transform: translateX(4px); }
        .public-card { height: 100%; overflow: hidden; border: 1px solid var(--line); border-radius: 18px; background: #fff; box-shadow: 0 5px 20px rgba(21,51,29,.035); transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; }
        .public-card:hover { border-color: #d3ddce; box-shadow: 0 18px 38px rgba(21,51,29,.11); transform: translateY(-5px); }
        .book-cover-wrap { position: relative; overflow: hidden; background: #eaf0e7; }
        .book-cover { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; transition: transform .35s ease; }
        .public-card:hover .book-cover { transform: scale(1.035); }
        .book-cover-placeholder { display: grid; width: 100%; aspect-ratio: 3 / 4; place-items: center; background: radial-gradient(circle at 70% 22%,#fff5dc,transparent 35%), linear-gradient(145deg,#dfece0,#f6f1e3); color: #72a17a; font-size: 2rem; }
        .book-cover-placeholder--portrait { aspect-ratio: 3 / 4; }
        .book-card__body { display: flex; min-height: 166px; flex-direction: column; align-items: flex-start; padding: 1rem 1.1rem 1.1rem; }
        .book-card__genre { color: var(--green); font-size: .67rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .book-card__title { display: -webkit-box; overflow: hidden; margin: .45rem 0 .25rem; -webkit-box-orient: vertical; -webkit-line-clamp: 2; font-size: .99rem; font-weight: 750; line-height: 1.35; }
        .book-card__title a { color: var(--ink); text-decoration: none; }
        .book-card__author { overflow: hidden; max-width: 100%; color: var(--muted); font-size: .78rem; text-overflow: ellipsis; white-space: nowrap; }
        .availability-pill { display: inline-flex; align-items: center; gap: .4rem; margin-top: auto; padding: .36rem .62rem; border: 1px solid #d5e8d7; border-radius: 999px; background: #f0f7ef; color: #347342; font-size: .67rem; font-weight: 700; }
        .empty-collection { display: flex; min-height: 215px; flex-direction: column; align-items: center; justify-content: center; border: 1px dashed #d6dece; border-radius: 20px; background: linear-gradient(145deg,#fffdfa,#f4f4eb); text-align: center; }
        .empty-collection__icon { display: grid; width: 54px; height: 54px; margin-bottom: .85rem; place-items: center; border-radius: 18px; background: var(--green-soft); color: var(--green); font-size: 1.25rem; }
        .home-about { position: relative; overflow: hidden; background: #e9eee2; }
        .home-about::after { position: absolute; right: -120px; bottom: -180px; width: 350px; height: 350px; border: 1px solid rgba(23,131,75,.12); border-radius: 50%; box-shadow: 0 0 0 35px rgba(23,131,75,.025), 0 0 0 75px rgba(23,131,75,.02); content: ''; pointer-events: none; }
        .about-mark { display: grid; width: 48px; height: 48px; place-items: center; border: 1px solid rgba(23,131,75,.15); border-radius: 15px; background: #f5f5ec; color: var(--green); }
        .visit-card { position: relative; overflow: hidden; border: 0; background: var(--green-dark); color: #fff; }
        .visit-card::after { position: absolute; right: -60px; bottom: -100px; width: 240px; height: 240px; border: 1px solid rgba(255,255,255,.13); border-radius: 50%; box-shadow: 0 0 0 25px rgba(255,255,255,.035); content: ''; }
        .visit-card .visit-row { position: relative; z-index: 1; display: flex; gap: .85rem; color: rgba(255,255,255,.82); font-size: .82rem; line-height: 1.65; }
        .visit-card .visit-row i { width: 18px; flex: 0 0 18px; margin-top: .18rem; color: #ecc681; }
        .visit-card .visit-row a { color: #f0d7ab; }
        .catalog-hero { padding: clamp(2.7rem,6vw,4.5rem) 0 4.7rem; background: radial-gradient(circle at 85% 15%,rgba(234,185,109,.15),transparent 25%), linear-gradient(115deg,#103c2c,#1b6944); color: #fff; }
        .catalog-hero h1 { margin: .55rem 0; font-family: var(--serif); font-size: clamp(2.5rem,5vw,4rem); letter-spacing: -.045em; }
        .catalog-hero p { max-width: 570px; color: rgba(255,255,255,.73); line-height: 1.7; }
        .catalog-search { position: relative; z-index: 2; margin-top: -2.35rem; }
        .search-panel { padding: 1.1rem; border: 1px solid rgba(224,229,216,.9); border-radius: 18px; background: #fffefa; box-shadow: 0 16px 38px rgba(23,50,31,.1); }
        .search-panel .form-control, .search-panel .form-select { min-height: 46px; border-color: #e4e8df; border-radius: 11px; font-size: .88rem; }
        .search-panel .form-control:focus, .search-panel .form-select:focus { border-color: #72a77b; box-shadow: 0 0 0 .2rem rgba(23,131,75,.11); }
        .catalog-toolbar { display: flex; align-items: end; justify-content: space-between; gap: 1rem; margin: 2.2rem 0 1.2rem; }
        .catalog-toolbar p { color: var(--muted); font-size: .82rem; }
        .catalog-toolbar strong { color: var(--green-dark); }
        .catalog-chip { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem .8rem; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: #55655b; font-size: .75rem; font-weight: 600; text-decoration: none; }
        .catalog-chip:hover, .catalog-chip.active { border-color: #b7d0b8; background: #eff6ed; color: var(--green-dark); }
        .catalog-pagination .pagination { gap: .35rem; }
        .catalog-pagination .page-link { border-color: var(--line); border-radius: 9px !important; color: var(--green-dark); }
        .catalog-pagination .page-item.active .page-link { border-color: var(--green); background: var(--green); color: #fff; }
        .book-detail-shell { padding: clamp(1rem,4vw,2.4rem); border: 1px solid var(--line); border-radius: 24px; background: #fffefa; box-shadow: 0 14px 40px rgba(21,51,29,.065); }
        .book-detail-cover { overflow: hidden; border-radius: 18px; background: #eaf0e7; box-shadow: 0 15px 32px rgba(25,46,28,.15); }
        .book-detail-cover img, .book-detail-cover .book-cover-placeholder { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; }
        .detail-label { color: var(--muted); font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .detail-value { margin-top: .25rem; color: var(--ink); font-size: .9rem; font-weight: 650; }
        .detail-meta { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: .85rem; }
        .detail-meta__item { padding: .8rem; border: 1px solid #eaebe3; border-radius: 12px; background: #fafaf4; }
        .availability-box { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .85rem 1rem; border: 1px solid #dce8d7; border-radius: 14px; background: #eff5ec; }
        .availability-box strong { color: var(--green-dark); }
        .public-footer { margin-top: auto; background: #092b20; color: rgba(255,255,255,.68); }
        .public-footer a { color: #f0d7ab; }
        .public-footer__brand { color: #fff; font-family: 'Plus Jakarta Sans',sans-serif; font-weight: 800; }
        .public-footer__line { border-color: rgba(255,255,255,.13) !important; }
        @media (max-width: 767.98px) {
            .public-nav .container { min-height: 66px; }
            .public-nav .navbar-collapse { padding: .55rem 0 1rem; }
            .public-nav .nav-link { padding: .6rem .25rem !important; }
            .public-nav .nav-link::after { right: auto; bottom: .25rem; left: .25rem; width: 22px; }
            .home-hero__inner { padding-top: 3.4rem; padding-bottom: 3.7rem; }
            .home-hero__visual { min-height: 320px; margin-top: .5rem; }
            .hero-art { width: min(86%,340px); transform: translate(-50%,-50%); }
            .hero-art__sun { width: 65px; }
            .hero-note--top { top: 6%; right: 2%; }
            .hero-note--bottom { bottom: 4%; left: 1%; }
            .stats-panel { grid-template-columns: 1fr; }
            .stat-item { padding: .85rem 1rem; }
            .stat-item + .stat-item { border-top: 1px solid var(--line); border-left: 0; }
            .stat-item__icon { width: 38px; height: 38px; flex-basis: 38px; }
            .catalog-hero { padding-bottom: 3.8rem; }
            .catalog-toolbar { align-items: start; flex-direction: column; gap: .4rem; }
        }
        @media (max-width: 575.98px) {
            .brand img { width: 38px; height: 38px; }
            .brand__copy small { max-width: 175px; font-size: .53rem; }
            .home-hero h1 { font-size: clamp(2.75rem,12vw,3.8rem); }
            .home-hero__description { font-size: .9rem; }
            .home-hero__buttons .btn { flex: 1; padding: .75rem .75rem; font-size: .78rem; }
            .home-hero__visual { min-height: 280px; }
            .hero-art { width: min(82%,290px); }
            .hero-art__book { width: 51%; height: 63%; }
            .hero-art__book-mark { width: 58px; height: 58px; }
            .hero-note { padding: .6rem .7rem; }
            .hero-note strong { font-size: .68rem; }
            .hero-note small { font-size: .58rem; }
            .section-space { padding-top: 3.4rem; padding-bottom: 3.4rem; }
            .book-card__body { min-height: 156px; padding: .8rem; }
            .book-card__title { font-size: .88rem; }
            .book-card__author { font-size: .72rem; }
            .search-panel { padding: .9rem; }
            .detail-meta { gap: .55rem; }
            .detail-meta__item { padding: .65rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="public-nav navbar navbar-expand-md">
        <div class="container">
            <a class="brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo TBM Bale Aksara" width="44" height="44" style="border-radius: 22%;">
                <span class="brand__copy">TBM Bale Aksara<small>Taman Baca Masyarakat</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <div class="navbar-nav ms-auto align-items-md-center gap-md-2">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}" href="{{ route('catalog.index') }}">Katalog Buku</a>
                    @auth
                        <a class="btn btn-green rounded-pill px-3 ms-md-2 my-2 my-md-0" href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge me-1"></i>Dasbor Petugas</a>
                    @else
                        <a class="btn btn-green rounded-pill px-3 ms-md-2 my-2 my-md-0" href="{{ route('login') }}"><i class="fa-solid fa-lock me-1"></i>Login Petugas</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="public-footer pt-4 pb-3">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('images/logo_tbm.png') }}" alt="" width="34" height="34" loading="lazy" decoding="async" class="rounded-circle bg-white p-1">
                    <div><div class="public-footer__brand">TBM Bale Aksara</div><small>Yayasan Madania Universal Nusantara</small></div>
                </div>
                <a class="text-decoration-none fw-semibold" href="{{ route('catalog.index') }}">Jelajahi koleksi <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="d-flex flex-column flex-sm-row justify-content-between gap-1 border-top public-footer__line pt-3 small">
                <span>&copy; {{ date('Y') }} TBM Bale Aksara. Ruang baca untuk semua.</span>
                <span>Pangandaran, Jawa Barat</span>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
