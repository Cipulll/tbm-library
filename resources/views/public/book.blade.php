@extends('layouts.public')

@section('title', $book->judul.' — Katalog TBM Bale Aksara')
@section('meta_description', \Illuminate\Support\Str::limit($book->deskripsi ?: $book->judul.' oleh '.$book->penulis, 155))

@section('content')
<section class="container py-4 py-md-5">
    <a href="{{ route('catalog.index') }}" class="section-link mb-3"><i class="fa-solid fa-arrow-left"></i>Kembali ke katalog</a>
    <article class="book-detail-shell mt-3">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-7 col-sm-6 col-md-4 mx-auto">
                <div class="book-detail-cover">
                    @if($book->cover_buku)
                        <img src="{{ asset($book->cover_buku) }}" alt="Sampul {{ $book->judul }}">
                    @else
                        <span class="book-cover-placeholder book-cover-placeholder--portrait"><i class="fa-solid fa-book-open"></i></span>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-8">
                <span class="eyebrow">{{ $book->genre?->nama_genre ?? 'Koleksi Bale Aksara' }}</span>
                <h1 class="mt-3 mb-2" style="font-family:var(--serif);font-size:clamp(2.2rem,4.7vw,3.8rem);letter-spacing:-.05em;line-height:1.04;color:var(--green-dark)">{{ $book->judul }}</h1>
                <p class="fs-5 text-secondary mb-4">{{ $book->penulis }}</p>

                <div class="availability-box mb-4">
                    <span><span class="detail-label d-block">Ketersediaan saat ini</span><strong>{{ $book->available_copies ? 'Siap menemani bacaanmu' : 'Sedang dibaca orang lain' }}</strong></span>
                    <span class="availability-pill mt-0"><i class="fa-solid {{ $book->available_copies ? 'fa-circle-check' : 'fa-clock' }}"></i>{{ $book->available_copies ? $book->available_copies.' tersedia' : 'Tidak tersedia' }}</span>
                </div>

                <div class="detail-meta">
                    <div class="detail-meta__item"><span class="detail-label">Penulis</span><div class="detail-value">{{ $book->penulis }}</div></div>
                    <div class="detail-meta__item"><span class="detail-label">Penerbit</span><div class="detail-value">{{ $book->penerbit ?: '-' }}</div></div>
                    <div class="detail-meta__item"><span class="detail-label">Tahun terbit</span><div class="detail-value">{{ $book->tahun_terbit ?: '-' }}</div></div>
                    <div class="detail-meta__item"><span class="detail-label">Bahasa</span><div class="detail-value">{{ $book->bahasa ?: '-' }}</div></div>
                    <div class="detail-meta__item"><span class="detail-label">ISBN</span><div class="detail-value">{{ $book->isbn ?: '-' }}</div></div>
                    <div class="detail-meta__item"><span class="detail-label">Lokasi rak</span><div class="detail-value">{{ $book->rack?->nama_rak ?? 'Hubungi petugas' }}</div></div>
                </div>

                @if($book->deskripsi)
                    <div class="mt-4">
                        <span class="eyebrow">Tentang buku</span>
                        <p class="mt-2 mb-0 text-secondary" style="line-height:1.85">{{ $book->deskripsi }}</p>
                    </div>
                @endif

                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mt-4">
                    <a href="tel:082295291118" class="btn btn-green rounded-pill px-4 py-2"><i class="fa-solid fa-phone me-2"></i>Tanya petugas</a>
                    <span class="small text-secondary">Ketersediaan dapat berubah sewaktu-waktu.</span>
                </div>
            </div>
        </div>
    </article>
</section>
@endsection
