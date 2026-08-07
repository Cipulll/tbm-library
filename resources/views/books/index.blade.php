@extends('layouts.app')

@section('title', 'Katalog Buku - TBM Bale Aksara')

@section('page_title', 'Katalog Buku')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Katalog Buku</li>
@endsection

@section('page_actions')
    <button class="btn btn-outline-success d-flex align-items-center gap-2 fs-7" data-bs-toggle="modal" data-bs-target="#importExcelModal">
        <i class="fa-solid fa-file-excel"></i> Import Excel
    </button>
    <a href="{{ route('books.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm fs-7">
        <i class="fa-solid fa-plus"></i> Tambah Buku
    </a>
@endsection

@section('content')

<!-- Filter & Search Section -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('books.index') }}" method="GET" class="row g-3 ajax-search-form">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-secondary"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul, penulis, ISBN, no inventaris..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="genre_id" class="form-select">
                    <option value="">Semua Genre</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" {{ request('genre_id') == $genre->id ? 'selected' : '' }}>{{ $genre->nama_genre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="rack_id" class="form-select">
                    <option value="">Semua Rak</option>
                    @foreach($racks as $rack)
                        <option value="{{ $rack->id }}" {{ request('rack_id') == $rack->id ? 'selected' : '' }}>{{ $rack->nama_rak }} ({{ $rack->kode_rak }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-1 d-grid">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Catalog Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 50px;">No</th>
                        <th style="width: 60px;">Cover</th>
                        <th>Katalog Buku</th>
                        <th>Kategori & Rak</th>
                        <th class="text-center">Stok & Sirkulasi</th>
                        <th>Status</th>
                        <th class="pe-4 text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $index => $book)
                        @php
                            $dipinjam = $book->jumlah_eksemplar - $book->stok_tersedia;
                        @endphp
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $books->firstItem() + $index }}</td>
                            <td>
                                @if($book->cover_buku)
                                    <img src="{{ asset($book->cover_buku) }}" alt="Cover" class="rounded shadow-sm" style="width: 45px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-light text-secondary rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 60px;">
                                        <i class="fa-solid fa-book-open fs-5 text-secondary opacity-50"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <h6 class="mb-0 text-dark fw-bold fs-7.5">{{ $book->judul }}</h6>
                                <div class="text-secondary fs-8 mt-0.5">
                                    <span class="me-1"><i class="fa-regular fa-user me-0.5"></i>{{ $book->penulis }}</span> | 
                                    <span class="ms-1"><i class="fa-solid fa-barcode me-0.5"></i>ISBN: {{ $book->isbn }}</span>
                                </div>
                                <span class="text-secondary fs-8">{{ $book->tahun_terbit }} | Bahasa: {{ $book->bahasa }}</span>
                            <td>
                                <span class="badge text-white d-inline-block mb-1" style="background-color: {{ $book->genre->warna_label ?? '#64748b' }}; font-size: 0.7rem;">
                                    {{ $book->genre->nama_genre ?? 'Tanpa Genre' }}
                                </span>
                                <span class="text-secondary fs-8 font-mono d-block"><i class="fa-solid fa-layer-group me-1"></i>Rak: {{ $book->rack->kode_rak ?? '-' }}</span>
                                <small class="text-secondary fs-8 d-block">{{ $book->rack->lokasi ?? '' }}</small>
                            </td>
                            <td class="text-center">
                                <div class="fs-7"><span class="fw-bold text-success">{{ $book->stok_tersedia }}</span> / <span class="fw-semibold text-secondary">{{ $book->jumlah_eksemplar }}</span></div>
                                <span class="badge bg-light text-secondary border px-1.5 py-0.5 fs-8 mt-1">Dipinjam: {{ $dipinjam }}</span>
                            </td>
                            <td>
                                @if($book->stok_tersedia > 0)
                                    <span class="badge bg-success-light text-success border px-2 py-1 fs-8">Tersedia</span>
                                @else
                                    <span class="badge bg-danger-light text-danger border px-2 py-1 fs-8">Dipinjam Habis</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-1.5">
                                    <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-info" title="Detail / Eksemplar">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Katalog">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="delete-form d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus Katalog" data-confirm-text="Seluruh data eksemplar dari buku ini juga akan dihapus permanen!">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-book-open fs-2 mb-2 d-block"></i>
                                Tidak ditemukan buku dalam katalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $books->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Import Excel Modal -->
<div class="modal fade" id="importExcelModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="importExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="importExcelModalLabel">Import Data Buku via Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('import.books') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="text-secondary small mb-3">Unggah file spreadsheet (.xlsx, .xls, .csv) dengan struktur kolom: <strong>isbn, judul, penulis, penerbit, tahun_terbit, genre, kode_rak, nama_rak, lokasi_rak, bahasa, jumlah_halaman, jumlah_eksemplar, deskripsi</strong>.</p>
                    <div class="mb-3">
                        <label for="file_excel" class="form-label">Pilih File Excel</label>
                        <input type="file" class="form-control" id="file_excel" name="file_excel" accept=".xlsx, .xls, .csv" required>
                        <span class="text-secondary fs-8 mt-1 d-block">Ukuran file maksimal 2 MB. Kolom judul dan isbn wajib diisi.</span>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success text-white">Upload & Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection


