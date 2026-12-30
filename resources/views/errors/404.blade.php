@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan — TBM Bale Aksara')
@section('meta_description', 'Halaman yang kamu cari tidak ditemukan di TBM Bale Aksara.')

@section('content')
<section class="container section-space">
    <div class="empty-collection p-4 p-md-5 mx-auto" style="max-width:640px">
        <span class="empty-collection__icon"><i class="fa-solid fa-compass"></i></span>
        <h1 class="h4 fw-bold mb-2">Halaman tidak ditemukan</h1>
        <p class="text-secondary mb-4">Sepertinya halaman ini sudah berpindah rak. Yuk kembali menjelajahi koleksi Bale Aksara.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-green rounded-pill px-4">Ke beranda</a>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-success rounded-pill px-4">Lihat katalog</a>
        </div>
    </div>
</section>
@endsection
