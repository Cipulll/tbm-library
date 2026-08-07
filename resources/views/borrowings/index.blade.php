@extends('layouts.app')

@section('title', 'Transaksi Peminjaman - TBM Bale Aksara')

@section('page_title', 'Transaksi Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Peminjaman</li>
@endsection

@section('page_actions')
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm fs-7">
        <i class="fa-solid fa-plus"></i> Peminjaman Baru
    </a>
@endsection

@section('content')

<!-- Filters Section -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('borrowings.index') }}" method="GET" class="row g-3 ajax-search-form">
            <!-- Search -->
            <div class="col-12 col-md-4">
                <label class="form-label small text-secondary">Pencarian</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-secondary border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Nama anggota, no anggota, judul..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Status -->
            <div class="col-6 col-md-2">
                <label class="form-label small text-secondary">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>

            <!-- Member -->
            <div class="col-6 col-md-3">
                <label class="form-label small text-secondary">Anggota</label>
                <select name="member_id" class="form-select">
                    <option value="">Semua Anggota</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ request('member_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }} ({{ $m->nomor_anggota }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Officer -->
            <div class="col-6 col-md-3">
                <label class="form-label small text-secondary">Petugas</label>
                <select name="user_id" class="form-select">
                    <option value="">Semua Petugas</option>
                    @foreach($officers as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Month/Year -->
            <div class="col-6 col-md-3">
                <label class="form-label small text-secondary">Bulan</label>
                <select name="month" class="form-select">
                    <option value="">Semua Bulan</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-secondary">Tahun</label>
                <select name="year" class="form-select">
                    <option value="">Semua Tahun</option>
                    @foreach(range(date('Y') - 3, date('Y') + 1) as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date Range -->
            <div class="col-12 col-md-4">
                <label class="form-label small text-secondary">Rentang Tanggal</label>
                <div class="input-group">
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    <span class="input-group-text bg-light border">-</span>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
            </div>

            <div class="col-12 col-md-2 d-grid align-self-end">
                <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrows-rotate me-1"></i>Reset Filter
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Nomor Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Petugas</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-center">Jumlah Buku</th>
                        <th>Status</th>
                        <th class="pe-4 text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $index => $borrow)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">{{ $borrowings->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-mono fs-7.5">{{ $borrow->member->nomor_anggota }}</span>
                            </td>
                            <td class="fw-bold text-dark">{{ $borrow->member->nama }}</td>
                            <td class="text-secondary small">{{ $borrow->user->nama }}</td>
                            <td class="text-dark fw-semibold small">{{ \Carbon\Carbon::parse($borrow->tanggal_pinjam)->format('d M Y') }}</td>
                            <td class="text-danger fw-semibold small">{{ \Carbon\Carbon::parse($borrow->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                            <td class="text-center fw-bold text-primary">{{ $borrow->details->count() }}</td>
                            <td>
                                <span class="badge badge-status 
                                    {{ $borrow->status === 'Selesai' ? 'badge-tersedia' : '' }}
                                    {{ $borrow->status === 'Dipinjam' ? 'badge-dipinjam' : '' }}
                                    {{ $borrow->status === 'Terlambat' ? 'badge-hilang' : '' }}
                                px-2.5 py-1.5 fs-7.5">
                                    {{ $borrow->status }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <button class="btn btn-sm btn-outline-primary rounded-3" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailModal{{ $borrow->id }}">
                                    <i class="fa-solid fa-list-check me-1"></i>Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-hourglass-empty fs-2 mb-2 d-block"></i>
                                Tidak ditemukan riwayat peminjaman buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($borrowings->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Details Modals (Placed outside the table body loop to maintain valid HTML markup) -->
@foreach($borrowings as $borrow)
    <div class="modal fade" id="detailModal{{ $borrow->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $borrow->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="detailModalLabel{{ $borrow->id }}">Daftar Buku Dipinjam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <!-- Header Details -->
                    <div class="bg-light p-3 border-bottom d-flex justify-content-between">
                        <div>
                            <span class="text-secondary small d-block">Anggota Peminjam</span>
                            <strong class="text-dark">{{ $borrow->member->nama }} ({{ $borrow->member->nomor_anggota }})</strong>
                        </div>
                        <div class="text-end">
                            <span class="text-secondary small d-block">Jatuh Tempo</span>
                            <strong class="text-danger">{{ \Carbon\Carbon::parse($borrow->tanggal_jatuh_tempo)->format('d M Y') }}</strong>
                        </div>
                    </div>
                    
                    <!-- Items list -->
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kode Buku Copy</th>
                                <th>Nomor Inventaris</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Status Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrow->details as $detail)
                                <tr>
                                    <td class="ps-4 font-mono small">{{ $detail->bookCopy?->kode_buku_copy ?? '-' }}</td>
                                    <td class="font-mono small text-secondary">{{ $detail->bookCopy?->nomor_inventaris ?? '-' }}</td>
                                    <td class="fw-semibold text-dark">{{ $detail->bookCopy?->book?->judul ?? 'Buku Terhapus' }}</td>
                                    <td class="text-secondary small">{{ $detail->bookCopy?->book?->penulis ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $detail->status === 'Kembali' ? 'bg-success' : 'bg-primary' }} px-2 py-1 fs-8">
                                            {{ $detail->status === 'Kembali' ? 'Kembali' : 'Dipinjam' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($borrow->catatan)
                        <div class="p-3 border-top">
                            <span class="text-secondary small d-block">Catatan Transaksi</span>
                            <p class="mb-0 text-dark small">{{ $borrow->catatan }}</p>
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
