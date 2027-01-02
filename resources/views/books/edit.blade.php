@extends('layouts.app')

@section('title', 'Edit Buku - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-pencil-alt me-2"></i>Edit Buku</h4>
        <p class="text-secondary mb-0">Ubah informasi katalog buku: {{ $book->judul }}</p>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if($genres->isEmpty() || $racks->isEmpty())
                        <div class="alert alert-warning rounded-3" role="alert">
                            <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>Buku belum bisa disimpan: data genre/rak masih kosong</div>
                            <p class="mb-2 small">Genre dan rak wajib dipilih untuk setiap buku. Tambahkan dulu data yang masih kosong lewat tombol di bawah, lalu kembali ke formulir ini untuk melanjutkan.</p>
                            <div class="d-flex flex-wrap gap-2">
                                @if($genres->isEmpty())
                                    <a href="{{ route('genres.index') }}" class="btn btn-sm btn-warning fw-bold"><i class="fa-solid fa-tags me-1"></i>Tambah Genre Buku</a>
                                @endif
                                @if($racks->isEmpty())
                                    <a href="{{ route('racks.index') }}" class="btn btn-sm btn-warning fw-bold"><i class="fa-solid fa-border-all me-1"></i>Tambah Rak Buku</a>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="judul" class="form-label">Judul Buku</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $book->judul) }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="penulis" class="form-label">Penulis / Pengarang</label>
                            <input type="text" class="form-control @error('penulis') is-invalid @enderror" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" required>
                            @error('penulis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="penerbit" class="form-label">Penerbit</label>
                            <input type="text" class="form-control @error('penerbit') is-invalid @enderror" id="penerbit" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" required>
                            @error('penerbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                            <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" required>
                            @error('tahun_terbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="bahasa" class="form-label">Bahasa</label>
                            <input type="text" class="form-control @error('bahasa') is-invalid @enderror" id="bahasa" name="bahasa" value="{{ old('bahasa', $book->bahasa) }}" required>
                            @error('bahasa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="jumlah_halaman" class="form-label">Jumlah Halaman</label>
                            <input type="number" class="form-control @error('jumlah_halaman') is-invalid @enderror" id="jumlah_halaman" name="jumlah_halaman" value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" min="1" required>
                            @error('jumlah_halaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="genre_id" class="form-label">Genre Buku</label>
                            <select class="form-select @error('genre_id') is-invalid @enderror" id="genre_id" name="genre_id" required @disabled($genres->isEmpty())>
                                @if($genres->isEmpty())
                                    <option value="" disabled selected>Belum ada genre — tambahkan dulu</option>
                                @endif
                                @foreach($genres as $genre)
                                    <option value="{{ $genre->id }}" {{ old('genre_id', $book->genre_id) == $genre->id ? 'selected' : '' }}>{{ $genre->nama_genre }}</option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($genres->isEmpty())
                                <small class="text-warning-emphasis d-block mt-1">Belum ada genre. <a href="{{ route('genres.index') }}">Tambahkan genre</a> terlebih dahulu, lalu kembali ke sini.</small>
                            @endif
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="rack_id" class="form-label">Rak Buku</label>
                            <select class="form-select @error('rack_id') is-invalid @enderror" id="rack_id" name="rack_id" required @disabled($racks->isEmpty())>
                                @if($racks->isEmpty())
                                    <option value="" disabled selected>Belum ada rak — tambahkan dulu</option>
                                @endif
                                @foreach($racks as $rack)
                                    <option value="{{ $rack->id }}" {{ old('rack_id', $book->rack_id) == $rack->id ? 'selected' : '' }}>{{ $rack->nama_rak }} ({{ $rack->kode_rak }}) - {{ $rack->lokasi }}</option>
                                @endforeach
                            </select>
                            @error('rack_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($racks->isEmpty())
                                <small class="text-warning-emphasis d-block mt-1">Belum ada rak. <a href="{{ route('racks.index') }}">Tambahkan rak</a> terlebih dahulu, lalu kembali ke sini.</small>
                            @endif
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="jumlah_eksemplar" class="form-label">Jumlah Eksemplar <span class="text-secondary small">(Unit Fisik)</span></label>
                            <input type="number" class="form-control @error('jumlah_eksemplar') is-invalid @enderror" id="jumlah_eksemplar" name="jumlah_eksemplar" value="{{ old('jumlah_eksemplar', $book->jumlah_eksemplar) }}" min="{{ $book->copies()->count() }}" required>
                            <small class="text-secondary fs-8 mt-1 d-block">Jumlah eksemplar tidak boleh lebih kecil dari jumlah eksemplar saat ini ({{ $book->copies()->count() }}). Jika ditambah, sistem akan meng-generate unit baru.</small>
                            @error('jumlah_eksemplar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="cover_buku" class="form-label">Ubah Cover Buku</label>
                            <input type="file" class="form-control @error('cover_buku') is-invalid @enderror" id="cover_buku" name="cover_buku" accept="image/*" onchange="previewImage(this)">
                            <small class="text-secondary fs-8 mt-1 d-block">Biarkan kosong jika tidak ingin mengubah cover.</small>
                            @error('cover_buku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label">Sinopsis / Deskripsi Buku</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('books.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-3 px-4" @disabled($genres->isEmpty() || $racks->isEmpty())>{{ ($genres->isEmpty() || $racks->isEmpty()) ? 'Lengkapi Genre/Rak Dulu' : 'Update Katalog' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Image Preview Card -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <h6 class="fw-bold mb-3 text-dark">Pratinjau Cover</h6>
            <div class="d-flex justify-content-center mb-3">
                <div class="rounded shadow-sm d-flex align-items-center justify-content-center overflow-hidden" id="preview-container" style="width: 180px; height: 250px; border: {{ $book->cover_buku ? 'none' : '2px dashed #cbd5e1' }};">
                    <i class="fa-solid fa-image fs-1 opacity-50 {{ $book->cover_buku ? 'd-none' : '' }}" id="preview-icon"></i>
                    <img id="preview-img" src="{{ $book->cover_buku ? asset($book->cover_buku) : '' }}" class="{{ $book->cover_buku ? '' : 'd-none' }} w-100 h-100" style="object-fit: cover;">
                </div>
            </div>
            <p class="text-secondary small mb-0">Cover akan tampil sebagai visualisasi katalog di sistem perpustakaan.</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const container = document.getElementById('preview-container');
        const img = document.getElementById('preview-img');
        const icon = document.getElementById('preview-icon');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                img.src = e.target.result;
                img.classList.remove('d-none');
                icon.classList.add('d-none');
                container.style.border = 'none';
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            // Restore original cover if any, otherwise hide
            const originalCover = "{{ $book->cover_buku ? asset($book->cover_buku) : '' }}";
            if (originalCover) {
                img.src = originalCover;
                img.classList.remove('d-none');
                icon.classList.add('d-none');
                container.style.border = 'none';
            } else {
                img.src = '';
                img.classList.add('d-none');
                icon.classList.remove('d-none');
                container.style.border = '2px dashed #cbd5e1';
            }
        }
    }
</script>
@endsection
