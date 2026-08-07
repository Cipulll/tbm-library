@extends('layouts.app')

@section('title', 'Kelola Genre Buku - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-tags me-2"></i>Genre Buku</h4>
        <p class="text-secondary mb-0">Master data genre dan label kategori buku</p>
    </div>
    <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#addGenreModal">
        <i class="fa-solid fa-plus me-2"></i>Tambah Genre
    </button>
</div>

<!-- Alert Validation Errors -->
@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <h6 class="fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Gagal Menyimpan Data:</h6>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Nama Genre</th>
                        <th>Deskripsi</th>
                        <th style="width: 150px;">Warna Label</th>
                        <th class="pe-4 text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($genres as $index => $genre)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $genre->nama_genre }}</td>
                            <td class="text-secondary small">{{ $genre->deskripsi ?? '-' }}</td>
                            <td>
                                <span class="badge text-white" style="background-color: {{ $genre->warna_label }}; font-size: 0.8rem; padding: 0.4em 0.8em;">
                                    {{ $genre->warna_label }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editGenreModal{{ $genre->id }}">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-confirm-text="Data genre ini akan dihapus dari sistem!">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-folder-open fs-2 mb-2 d-block"></i>
                                Belum ada data genre.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Genre Modal -->
<div class="modal fade" id="addGenreModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addGenreModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="addGenreModalLabel">Tambah Genre Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('genres.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_genre" class="form-label">Nama Genre</label>
                        <input type="text" class="form-control" id="nama_genre" name="nama_genre" placeholder="Masukkan nama genre" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan deskripsi genre"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="warna_label" class="form-label">Warna Label</label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="color" class="form-control form-control-color border-0 p-0" id="warna_label" name="warna_label" value="#15803d" style="width: 50px; height: 38px;">
                            <span class="text-secondary small">Pilih warna untuk label kategori</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Genre</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Edit Modals (Placed outside the table body loop to maintain valid HTML markup) -->
@foreach($genres as $genre)
<!-- Edit Genre Modal -->
                        <div class="modal fade" id="editGenreModal{{ $genre->id }}" data-bs-backdrop="static" tabindex="-1" aria-labelledby="editGenreModalLabel{{ $genre->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title fw-bold" id="editGenreModalLabel{{ $genre->id }}">Edit Genre Buku</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('genres.update', $genre->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3 text-start">
                                                <label for="nama_genre{{ $genre->id }}" class="form-label">Nama Genre</label>
                                                <input type="text" class="form-control" id="nama_genre{{ $genre->id }}" name="nama_genre" value="{{ $genre->nama_genre }}" required>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="deskripsi{{ $genre->id }}" class="form-label">Deskripsi</label>
                                                <textarea class="form-control" id="deskripsi{{ $genre->id }}" name="deskripsi" rows="3">{{ $genre->deskripsi }}</textarea>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="warna_label{{ $genre->id }}" class="form-label">Warna Label</label>
                                                <div class="d-flex gap-2 align-items-center">
                                                    <input type="color" class="form-control form-control-color border-0 p-0" id="warna_label{{ $genre->id }}" name="warna_label" value="{{ $genre->warna_label }}" style="width: 50px; height: 38px;">
                                                    <span class="text-secondary small">Pilih warna untuk label kategori</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top bg-light py-2">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
@endforeach
@endsection


