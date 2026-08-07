@extends('layouts.app')

@section('title', 'Detail Buku - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-circle-info me-2"></i>Detail Katalog Buku</h4>
        <p class="text-secondary mb-0">Informasi spesifik katalog dan daftar eksemplar fisik</p>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali Ke Katalog
    </a>
</div>

<div class="row g-4 mb-4">
    <!-- Cover & Details Card -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center">
            <div class="d-flex justify-content-center mb-3">
                @if($book->cover_buku)
                    <img src="{{ asset($book->cover_buku) }}" alt="Cover" class="rounded-4 shadow-sm img-fluid" style="max-height: 280px; object-fit: cover;">
                @else
                    <div class="bg-light text-secondary rounded-4 shadow-sm d-flex align-items-center justify-content-center" style="width: 200px; height: 280px; border: 2px dashed #cbd5e1;">
                        <i class="fa-solid fa-book-open fs-1 opacity-25"></i>
                    </div>
                @endif
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $book->judul }}</h5>
            <span class="badge text-white mb-3 align-self-center px-3 py-1.5" style="background-color: {{ $book->genre->warna_label ?? '#64748b' }}; font-size: 0.8rem;">
                {{ $book->genre->nama_genre ?? 'Tanpa Genre' }}
            </span>
            <div class="border-top pt-3 text-start">
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Kode Katalog:</span>
                    <span class="fw-bold font-mono text-dark">{{ $book->kode_buku }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">ISBN:</span>
                    <span class="fw-semibold text-dark">{{ $book->isbn }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Penulis:</span>
                    <span class="text-dark">{{ $book->penulis }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Penerbit:</span>
                    <span class="text-dark">{{ $book->penerbit }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Tahun Terbit:</span>
                    <span class="text-dark">{{ $book->tahun_terbit }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Bahasa:</span>
                    <span class="text-dark">{{ $book->bahasa }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Jumlah Halaman:</span>
                    <span class="text-dark">{{ $book->jumlah_halaman }} hal</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Lokasi Rak:</span>
                    <span class="fw-semibold text-primary"><i class="fa-solid fa-layer-group me-1"></i>{{ $book->rack->nama_rak ?? '-' }} ({{ $book->rack->kode_rak ?? '-' }})</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Ditambahkan Oleh:</span>
                    <span class="text-dark small fw-medium">{{ $petugasNama }}</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 fs-7 border-bottom">
                    <span class="text-secondary">Tgl Ditambahkan:</span>
                    <span class="text-dark small">{{ $tanggalDitambahkan }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Description & Synopsys -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-quote-left text-primary me-2"></i>Sinopsis / Deskripsi</h5>
            <p class="text-secondary" style="line-height: 1.6; text-align: justify;">
                {{ $book->deskripsi ?? 'Tidak ada sinopsis atau deskripsi tambahan untuk buku ini.' }}
            </p>
            
            <div class="mt-auto bg-light rounded-4 p-3 border d-flex justify-content-around text-center">
                <div>
                    <span class="text-secondary small fw-medium">Total Eksemplar</span>
                    <h4 class="fw-bold text-primary mt-1 mb-0">{{ $book->jumlah_eksemplar }}</h4>
                </div>
                <div class="border-end"></div>
                <div>
                    <span class="text-secondary small fw-medium">Stok Tersedia</span>
                    <h4 class="fw-bold text-success mt-1 mb-0">{{ $book->stok_tersedia }}</h4>
                </div>
                <div class="border-end"></div>
                <div>
                    <span class="text-secondary small fw-medium">Status Sirkulasi</span>
                    <h4 class="fw-bold text-secondary mt-1 mb-0">
                        @if($book->stok_tersedia > 0)
                            <span class="badge bg-success-light text-success border font-normal fs-6 px-3 py-1">Tersedia</span>
                        @else
                            <span class="badge bg-danger-light text-danger border font-normal fs-6 px-3 py-1">Dipinjam Habis</span>
                        @endif
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Exemplars / Physical Copies Section -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-copy text-primary me-2"></i>Daftar Eksemplar Buku</h5>
    </div>
    <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" style="width: 80px;">No Copy</th>
                            <th>Kode Eksemplar</th>
                            <th>Nomor Inventaris</th>
                            <th>Status Buku</th>
                            <th class="pe-4 text-end" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($book->copies as $copy)
                            <tr>
                                <td class="ps-4 fw-semibold text-secondary">{{ $copy->nomor_eksemplar }}</td>
                                <td><span class="badge bg-light text-dark border font-mono fs-7.5">{{ $copy->kode_buku_copy }}</span></td>
                                <td><span class="badge bg-light text-primary border font-mono fs-7.5">{{ $copy->nomor_inventaris }}</span></td>
                                <td>
                                    <span class="badge badge-status 
                                        {{ $copy->status === 'Tersedia' ? 'badge-tersedia' : '' }}
                                        {{ $copy->status === 'Dipinjam' ? 'badge-dipinjam' : '' }}
                                        {{ $copy->status === 'Rusak' ? 'badge-rusak' : '' }}
                                        {{ $copy->status === 'Hilang' ? 'badge-hilang' : '' }}
                                        {{ $copy->status === 'Perbaikan' ? 'bg-warning-light text-warning' : '' }}
                                    px-2.5 py-1.5 fs-7.5">
                                        {{ $copy->status }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-1.5">
                                        <button type="button" class="btn btn-xs btn-outline-warning text-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#statusModal{{ $copy->id }}" 
                                                title="Ubah Status Fisik">
                                            <i class="fa-solid fa-pen"></i> Status
                                        </button>
                                        <a href="{{ route('books.copy.print-barcode', $copy->id) }}" class="btn btn-xs btn-outline-primary" target="_blank" title="Cetak Label Buku">
                                            <i class="fa-solid fa-print"></i> Label Buku
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </div>
</div>

<!-- History Tabs Section -->
<div class="card border-0 shadow-sm rounded-4 mt-4 mb-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Riwayat Sirkulasi & Fisik Buku</h5>
    </div>
    <div class="card-body p-4 pt-0">
        <!-- Tab Navigation -->
        <ul class="nav nav-pills mb-3 gap-2" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-3 px-4" id="pills-borrow-tab" data-bs-toggle="pill" data-bs-target="#pills-borrow" type="button" role="tab" aria-controls="pills-borrow" aria-selected="true">
                    <i class="fa-solid fa-arrow-right-arrow-left me-1.5"></i>Riwayat Peminjaman ({{ $riwayatPeminjaman->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-3 px-4" id="pills-damage-tab" data-bs-toggle="pill" data-bs-target="#pills-damage" type="button" role="tab" aria-controls="pills-damage" aria-selected="false">
                    <i class="fa-solid fa-heart-crack me-1.5"></i>Kerusakan ({{ $riwayatKerusakan->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-3 px-4" id="pills-lost-tab" data-bs-toggle="pill" data-bs-target="#pills-lost" type="button" role="tab" aria-controls="pills-lost" aria-selected="false">
                    <i class="fa-solid fa-ban me-1.5"></i>Kehilangan ({{ $riwayatKehilangan->count() }})
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="pills-tabContent">
            <!-- Peminjaman Tab -->
            <div class="tab-pane fade show active" id="pills-borrow" role="tabpanel" aria-labelledby="pills-borrow-tab">
                <div class="table-responsive">
                    <table class="table align-middle table-hover fs-7.5">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Eksemplar</th>
                                <th>Nama Anggota</th>
                                <th>Petugas</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatPeminjaman as $idx => $row)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><span class="badge bg-light text-dark border font-mono">{{ $row->bookCopy->kode_buku_copy }}</span></td>
                                    <td><strong>{{ $row->borrowing->member->nama ?? '-' }}</strong><br><small class="text-secondary">{{ $row->borrowing->member->nomor_anggota ?? '' }}</small></td>
                                    <td>{{ $row->borrowing->user->nama ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->borrowing->tanggal_pinjam)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->borrowing->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge {{ $row->status === 'Kembali' ? 'bg-success-light text-success' : 'bg-primary-light text-primary' }}">
                                            {{ $row->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat peminjaman buku ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kerusakan Tab -->
            <div class="tab-pane fade" id="pills-damage" role="tabpanel" aria-labelledby="pills-damage-tab">
                <div class="table-responsive">
                    <table class="table align-middle table-hover fs-7.5">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Eksemplar</th>
                                <th>Peminjam Terakhir</th>
                                <th>Tgl Kembali</th>
                                <th>Kondisi Fisik</th>
                                <th>Petugas</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatKerusakan as $idx => $row)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><span class="badge bg-light text-dark border font-mono">{{ $row->bookCopy->kode_buku_copy }}</span></td>
                                    <td><strong>{{ $row->borrowing->member->nama ?? '-' }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal_kembali)->format('d M Y') }}</td>
                                    <td><span class="badge bg-danger text-white">{{ $row->kondisi_buku }}</span></td>
                                    <td>{{ $row->user->nama ?? '-' }}</td>
                                    <td>{{ $row->catatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Tidak ada riwayat kerusakan buku ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kehilangan Tab -->
            <div class="tab-pane fade" id="pills-lost" role="tabpanel" aria-labelledby="pills-lost-tab">
                <div class="table-responsive">
                    <table class="table align-middle table-hover fs-7.5">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Eksemplar</th>
                                <th>Peminjam Terakhir</th>
                                <th>Tgl Kembali</th>
                                <th>Petugas</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatKehilangan as $idx => $row)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><span class="badge bg-light text-dark border font-mono">{{ $row->bookCopy->kode_buku_copy }}</span></td>
                                    <td><strong>{{ $row->borrowing->member->nama ?? '-' }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal_kembali)->format('d M Y') }}</td>
                                    <td>{{ $row->user->nama ?? '-' }}</td>
                                    <td>{{ $row->catatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada laporan kehilangan buku ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>

<!-- Status Update Modals (Placed outside the table body loop to maintain valid HTML markup) -->
@foreach($book->copies as $copy)
    <div class="modal" id="statusModal{{ $copy->id }}" tabindex="-1" aria-labelledby="statusModalLabel{{ $copy->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-bold" id="statusModalLabel{{ $copy->id }}">Ubah Status Eksemplar</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('books.copy.status', $copy->id) }}" method="POST">
                    @csrf
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="form-label font-medium small">Status Kondisi</label>
                            <select class="form-select" name="status" required>
                                <option value="Tersedia" {{ $copy->status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Perbaikan" {{ $copy->status === 'Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                                <option value="Rusak" {{ $copy->status === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="Hilang" {{ $copy->status === 'Hilang' ? 'selected' : '' }}>Hilang</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

