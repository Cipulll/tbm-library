@extends('layouts.public')

@section('title', 'Katalog Buku — TBM Bale Aksara')

@section('content')
<section class="catalog-hero">
    <div class="container">
        <span class="eyebrow" style="color:#eac585">Ruang baca untuk semua</span>
        <h1>Selalu ada cerita<br>yang menunggumu.</h1>
        <p>Jelajahi koleksi Bale Aksara. Temukan bacaan yang membuat penasaran, mengajak bermimpi, atau memberi sudut pandang baru.</p>
    </div>
</section>

<section class="container pb-5">
    <form method="GET" action="{{ route('catalog.index') }}" class="catalog-search">
        <div class="search-panel">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label for="q" class="form-label small fw-bold">Apa yang ingin kamu baca?</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0 bg-white" style="border-color:#e4e8df;border-radius:11px 0 0 11px"><i class="fa-solid fa-magnifying-glass text-success"></i></span>
                        <input id="q" name="q" type="search" autocomplete="off" enterkeyhint="search" maxlength="120" class="form-control border-start-0" style="border-radius:0 11px 11px 0" value="{{ request('q') }}" placeholder="Judul, penulis, penerbit, atau ISBN">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <label for="genre_id" class="form-label small fw-bold">Pilih kategori</label>
                    <select id="genre_id" name="genre_id" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id }}" @selected(request('genre_id') == $genre->id)>{{ $genre->nama_genre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex align-items-center gap-3">
                    <label class="form-check d-flex align-items-center gap-2 mb-0 me-auto">
                        <input class="form-check-input m-0" type="checkbox" name="tersedia" value="1" @checked(request()->boolean('tersedia'))>
                        <span class="small text-nowrap">Siap dipinjam</span>
                    </label>
                    <button class="btn btn-green rounded-pill px-3" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i>Cari</button>
                </div>
            </div>
        </div>
    </form>

    <div class="catalog-toolbar">
        <div>
            <span class="eyebrow">Temukan bacaanmu</span>
            <p class="mb-0 mt-2"><strong>{{ number_format($books->total()) }} judul</strong> dalam koleksi</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="catalog-chip {{ request()->query() ? '' : 'active' }}"><i class="fa-solid fa-border-all"></i>Semua buku</a>
    </div>

    @if(request('q') || request('genre_id') || request()->boolean('tersedia'))
        <div class="d-flex flex-wrap gap-2 mb-3">
            @if(request('q'))
                <a class="catalog-chip" href="{{ route('catalog.index', request()->except('q', 'page')) }}"><i class="fa-solid fa-xmark"></i>{{ request('q') }}</a>
            @endif
            @if(request('genre_id'))
                @php $activeGenre = $genres->firstWhere('id', request('genre_id')); @endphp
                @if($activeGenre)
                    <a class="catalog-chip" href="{{ route('catalog.index', request()->except('genre_id', 'page')) }}"><i class="fa-solid fa-xmark"></i>{{ $activeGenre->nama_genre }}</a>
                @endif
            @endif
            @if(request()->boolean('tersedia'))
                <a class="catalog-chip" href="{{ route('catalog.index', request()->except('tersedia', 'page')) }}"><i class="fa-solid fa-xmark"></i>Siap dipinjam</a>
            @endif
        </div>
    @endif

    <div class="row g-3 g-lg-4">
        @forelse($books as $book)
            <div class="col-6 col-lg-3">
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
                        <h2 class="book-card__title"><a href="{{ route('catalog.show', $book) }}">{{ $book->judul }}</a></h2>
                        <p class="book-card__author mb-3">{{ $book->penulis }}</p>
                        <span class="availability-pill {{ $book->available_copies ? '' : 'bg-light text-secondary border-secondary-subtle' }}">
                            <i class="fa-solid {{ $book->available_copies ? 'fa-circle-check' : 'fa-clock' }}"></i>
                            {{ $book->available_copies ? $book->available_copies.' tersedia' : 'Sedang dipinjam' }}
                        </span>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-collection p-4 p-md-5">
                    <span class="empty-collection__icon"><i class="fa-solid fa-book-open"></i></span>
                    @if(request('q') || request('genre_id') || request()->boolean('tersedia'))
                        <h2 class="h5 fw-bold mb-2">Belum menemukan bukunya?</h2>
                        <p class="text-secondary mb-3">Coba kata kunci atau kategori lain. Mungkin cerita favoritmu bersembunyi di rak yang berbeda.</p>
                        <a href="{{ route('catalog.index') }}" class="btn btn-green rounded-pill px-4">Tampilkan semua koleksi</a>
                    @else
                        <h2 class="h5 fw-bold mb-2">Koleksi sedang disiapkan</h2>
                        <p class="text-secondary mb-3">Katalog buku TBM Bale Aksara sedang kami siapkan dan akan segera tampil di sini. Sementara itu, silakan berkunjung dan membaca langsung di TBM.</p>
                        <a href="{{ route('home') }}#kunjungi" class="btn btn-green rounded-pill px-4">Lihat informasi kunjungan</a>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    @if($books->hasPages())
        <div class="catalog-pagination mt-4">{{ $books->links() }}</div>
    @endif
</section>
@endsection
