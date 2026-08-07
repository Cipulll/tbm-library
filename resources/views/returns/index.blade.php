@extends('layouts.app')

@section('title', 'Transaksi Pengembalian - TBM Bale Aksara')

@section('page_title', 'Transaksi Pengembalian')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Pengembalian</li>
@endsection

@section('page_actions')
    <a href="{{ route('returns.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm fs-7">
        <i class="fa-solid fa-plus"></i> Pengembalian Baru
    </a>
@endsection

@section('content')

<!-- Filters Section -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('returns.index') }}" method="GET" class="row g-3">
            <div class="col-12 col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-white text-secondary border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama anggota, nomor anggota, kode buku copy, nomor inventaris, judul..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-md-3 d-grid">
                <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrows-rotate me-1"></i>Reset Filter
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Returns Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Nomor Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Buku Copy</th>
                        <th>Judul Buku</th>
                        <th>Tgl Kembali</th>
                        <th>Kondisi Buku</th>
                        <th class="text-end">Denda</th>
                        <th>Petugas</th>
                        <th class="pe-4">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $index => $ret)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $returns->firstItem() + $index }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-mono fs-7.5">{{ $ret->borrowing->member->nomor_anggota }}</span>
                            </td>
                            <td class="fw-bold text-dark">{{ $ret->borrowing->member->nama }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-mono fs-8 d-block mb-1">{{ $ret->bookCopy?->kode_buku_copy ?? '-' }}</span>
                                <span class="badge bg-light text-primary border font-mono fs-8 d-block">{{ $ret->bookCopy?->nomor_inventaris ?? '-' }}</span>
                            </td>
                            <td>
                                <h6 class="mb-0 text-dark small fw-semibold">{{ $ret->bookCopy?->book?->judul ?? 'Buku Terhapus' }}</h6>
                                <span class="text-secondary fs-8">{{ $ret->bookCopy?->book?->penulis ?? '-' }}</span>
                            </td>
                            <td class="text-dark fw-medium small">{{ \Carbon\Carbon::parse($ret->tanggal_kembali)->format('d M Y') }}</td>
                            <td>
                                <span class="badge 
                                    {{ $ret->kondisi_buku === 'Baik' ? 'bg-success-light text-success border-success' : '' }}
                                    {{ $ret->kondisi_buku === 'Rusak' ? 'bg-warning-light text-warning border-warning' : '' }}
                                    {{ $ret->kondisi_buku === 'Hilang' ? 'bg-danger-light text-danger border-danger' : '' }}
                                border px-2.5 py-1.5 fs-8">
                                    {{ $ret->kondisi_buku }}
                                </span>
                            </td>
                            <td class="text-end fw-bold {{ $ret->denda > 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($ret->denda, 0, ',', '.') }}
                            </td>
                            <td class="text-secondary small">{{ $ret->user->nama }}</td>
                            <td class="pe-4 text-secondary small text-truncate" style="max-width: 150px;" title="{{ $ret->catatan }}">
                                {{ $ret->catatan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-hourglass-empty fs-2 mb-2 d-block"></i>
                                Belum ada riwayat pengembalian buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($returns->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
