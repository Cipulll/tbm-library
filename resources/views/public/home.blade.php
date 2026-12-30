@extends('layouts.public')

@section('title', 'TBM Bale Aksara — Ruang Baca untuk Semua')
@section('meta_description', 'Jelajahi koleksi buku dan informasi Taman Baca Masyarakat Bale Aksara.')

@section('content')
<section class="home-hero">
    <div class="container">
        <div class="row align-items-center home-hero__inner">
            <div class="col-12 col-lg-7">
                <div class="home-hero__copy">
                    <span class="home-hero__kicker"><i class="fa-solid fa-sparkles"></i> Taman Baca Masyarakat · Pangandaran</span>
                    <h1>Membuka jendela<br>dunia, <em>merangkai</em><br>masa depan.</h1>
                    <p class="home-hero__description">Satu buku bisa membawa kita ke mana saja. Temukan bacaan, pengetahuan, dan ruang tumbuh bersama di TBM Bale Aksara.</p>
                    <div class="d-flex flex-wrap gap-2 home-hero__buttons">
                        <a href="{{ route('catalog.index') }}" class="btn btn-cream rounded-pill"><i class="fa-solid fa-book-open me-2"></i>Jelajahi koleksi</a>
                        <a href="#kunjungi" class="btn btn-outline-light rounded-pill"><i class="fa-solid fa-location-dot me-2"></i>Kunjungi kami</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="home-hero__visual" aria-hidden="true">
                    <div class="hero-art">
                        <div class="hero-art__halo"></div>
                        <div class="hero-art__sun"></div>
                        <div class="hero-art__book">
                            <span class="hero-art__book-mark"><i class="fa-solid fa-leaf"></i></span>
                            <span class="hero-art__book-copy">
                                <small>Ruang untuk</small>
                                <strong>tumbuh<br>bersama</strong>
                                <span>Bale Aksara · Pangandaran</span>
                            </span>
                        </div>
                    </div>
                    <div class="hero-note hero-note--top">
                        <i class="fa-solid fa-book-bookmark"></i>
                        <span><small>Temukan bacaan baru</small><strong>Untuk setiap rasa ingin tahu</strong></span>
                    </div>
                    <div class="hero-note hero-note--bottom">
                        <i class="fa-solid fa-heart"></i>
                        <span><small>Ruang baca yang ramah</small><strong>Terbuka untuk masyarakat</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container home-stats" aria-label="Ringkasan koleksi">
    <div class="stats-panel">
        <div class="stat-item">
            <span class="stat-item__icon"><i class="fa-solid fa-book"></i></span>
            <span><strong>{{ number_format($catalogStats['titles']) }}</strong><span>Judul dalam katalog</span></span>
        </div>
        <div class="stat-item">
            <span class="stat-item__icon"><i class="fa-solid fa-book-open-reader"></i></span>
            <span><strong>{{ number_format($catalogStats['availableCopies']) }}</strong><span>Buku siap dibaca</span></span>
        </div>
        <div class="stat-item">
            <span class="stat-item__icon"><i class="fa-solid fa-layer-group"></i></span>
            <span><strong>{{ number_format($catalogStats['genres']) }}</strong><span>Ragam kategori</span></span>
        </div>
    </div>
</section>

<section class="container section-space">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div class="section-heading">
            <span class="eyebrow">Jelajahi koleksi</span>
            <h2>Cerita baik dimulai dari satu halaman.</h2>
            <p class="mb-0">Temukan bacaan pilihan untuk menemani belajar, berimajinasi, dan melihat dunia dari sudut yang baru.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="section-link">Lihat semua buku <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="row g-3 g-lg-4">
        @forelse($featuredBooks as $book)
            <div class="col-6 col-lg-4">
                <article class="public-card">
                    <a href="{{ route('catalog.show', $book) }}" class="book-cover-wrap d-block text-decoration-none" aria-label="Lihat detail {{ $book->judul }}">
                        @if($book->cover_buku)
                            <img class="book-cover" src="{{ asset($book->cover_buku) }}" alt="Sampul {{ $book->judul }}" loading="lazy">
                        @else
                            <span class="book-cover-placeholder"><i class="fa-solid fa-book-open"></i></span>
                        @endif
                    </a>
                    <div class="book-card__body">
                        <span class="book-card__genre">{{ $book->genre?->nama_genre ?? 'Koleksi umum' }}</span>
                        <h3 class="book-card__title"><a href="{{ route('catalog.show', $book) }}">{{ $book->judul }}</a></h3>
                        <p class="book-card__author mb-3">{{ $book->penulis }}</p>
                        <span class="availability-pill {{ $book->available_copies ? '' : 'bg-light text-secondary border-secondary-subtle' }}"><i class="fa-solid {{ $book->available_copies ? 'fa-circle-check' : 'fa-clock' }}"></i>{{ $book->available_copies ? $book->available_copies.' eksemplar tersedia' : 'Sedang dipinjam' }}</span>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-collection p-4 p-md-5">
                    <span class="empty-collection__icon"><i class="fa-solid fa-book-open"></i></span>
                    <h3 class="h5 fw-bold mb-2">Rak digital sedang disiapkan</h3>
                    <p class="text-secondary mb-3">Koleksi buku akan tampil di sini. Sementara itu, mampir dan temukan bacaan favoritmu langsung di TBM.</p>
                    <a href="#kunjungi" class="section-link">Lihat informasi kunjungan <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        @endforelse
    </div>
</section>

<section class="home-about py-5 py-lg-6">
    <div class="container position-relative">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-12 col-lg-6">
                <div class="h-100 py-lg-4">
                    <span class="eyebrow">Tentang Bale Aksara</span>
                    <h2 class="mt-3 mb-3" style="max-width:510px;font-family:var(--serif);font-size:clamp(2rem,4vw,3rem);letter-spacing:-.045em;line-height:1.08;color:var(--green-dark)">Tempat kecil, untuk mimpi yang besar.</h2>
                    <p class="text-secondary mb-4" style="max-width:520px;line-height:1.85">Taman Baca Masyarakat Bale Aksara hadir di bawah naungan Yayasan Madania Universal Nusantara untuk mendukung minat baca dan memperluas akses masyarakat terhadap bahan bacaan.</p>
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <span class="about-mark"><i class="fa-solid fa-book-open"></i></span>
                        <div><h3 class="h6 fw-bold mb-1">Belajar sepanjang hayat</h3><p class="small text-secondary mb-0">Bacaan dan ruang belajar untuk anak-anak hingga masyarakat umum.</p></div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="about-mark"><i class="fa-solid fa-people-group"></i></span>
                        <div><h3 class="h6 fw-bold mb-1">Tumbuh bersama komunitas</h3><p class="small text-secondary mb-0">Ruang untuk bertemu, berbagi cerita, dan mengembangkan gagasan.</p></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6" id="kunjungi">
                <div class="public-card visit-card p-4 p-md-5">
                    <span class="eyebrow" style="color:#eac585">Mari berkunjung</span>
                    <h2 class="h3 fw-bold mt-3 mb-4 text-white">Kami senang menyambutmu.</h2>
                    <div class="d-flex flex-column gap-3">
                        <div class="visit-row"><i class="fa-solid fa-location-dot"></i><span>Dusun Sukasirna RT/RW 005/003, Desa Bungur Raya, Kecamatan Langkaplancar, Kabupaten Pangandaran</span></div>
                        <div class="visit-row"><i class="fa-solid fa-clock"></i><span><strong class="text-white">Senin–Jumat</strong> · 08.00–16.00 WIB<br><strong class="text-white">Sabtu</strong> · 09.00–14.00 WIB</span></div>
                        <div class="visit-row"><i class="fa-solid fa-phone"></i><span><a href="tel:082295291118" class="text-decoration-none fw-semibold">0822-9529-1118</a></span></div>
                        <div class="visit-row"><i class="fa-solid fa-envelope"></i><span><a href="mailto:tbm.baleaksara@gmail.com" class="text-decoration-none">tbm.baleaksara@gmail.com</a></span></div>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="btn btn-cream rounded-pill mt-4 px-4">Lihat katalog <i class="fa-solid fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
