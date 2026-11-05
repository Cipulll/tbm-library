@extends('layouts.app')

@section('title', 'Detail Anggota - TBM Bale Aksara')

@section('page_title', 'Detail Anggota')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('members.index') }}" class="text-success text-decoration-none">Anggota</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail</li>
@endsection

@section('page_actions')
    <a href="{{ route('members.print-card', $member->id) }}" target="_blank" class="btn btn-outline-success rounded-3 fs-7 shadow-sm">
        <i class="fa-solid fa-print me-1"></i> Cetak Kartu
    </a>
    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary rounded-3 fs-7">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')

<div class="row g-4">
    <!-- Member Profile Info -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm p-4 text-center">
            <div class="d-flex justify-content-center mb-3">
                @if($member->foto)
                    <img src="{{ asset($member->foto) }}" alt="Foto" class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #15803d;">
                @else
                    <div class="bg-light text-secondary rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 3px solid #15803d;">
                        <i class="fa-solid fa-user fs-1 opacity-50 text-success"></i>
                    </div>
                @endif
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $member->nama }}</h5>
            <span class="badge {{ $member->status === 'Aktif' ? 'bg-success' : 'bg-danger' }} align-self-center px-3 py-1 mb-4">
                Anggota {{ $member->status }}
            </span>

            <div class="border-top pt-3 text-start">
                <div class="mb-3 fs-7.5 border-bottom pb-2">
                    <span class="text-secondary d-block">Nomor Anggota</span>
                    <span class="fw-bold text-dark font-mono">{{ $member->nomor_anggota }}</span>
                </div>
                <div class="mb-3 fs-7.5 border-bottom pb-2">
                    <span class="text-secondary d-block">Jenis Kelamin</span>
                    <span class="text-dark fw-medium">{{ $member->jenis_kelamin }}</span>
                </div>
                <div class="mb-3 fs-7.5 border-bottom pb-2">
                    <span class="text-secondary d-block">Tempat, Tanggal Lahir</span>
                    <span class="text-dark fw-medium">
                        {{ $member->tempat_lahir ?? '-' }}, {{ $member->tanggal_lahir ? \Carbon\Carbon::parse($member->tanggal_lahir)->format('d M Y') : '-' }}
                    </span>
                </div>
                <div class="mb-3 fs-7.5 border-bottom pb-2">
                    <span class="text-secondary d-block">Email</span>
                    <span class="text-dark fw-medium">{{ $member->email ?? '-' }}</span>
                </div>
                <div class="mb-3 fs-7.5 border-bottom pb-2">
                    <span class="text-secondary d-block">Kelas</span>
                    <span class="text-dark fw-medium">{{ $member->kelas ?? '-' }}</span>
                </div>
                <div class="mb-3 fs-7.5 border-bottom pb-2">
                    <span class="text-secondary d-block">Nomor WhatsApp / HP</span>
                    <span class="text-dark fw-medium">{{ $member->nomor_hp }}</span>
                </div>
                <div class="mb-3 fs-7.5">
                    <span class="text-secondary d-block">Alamat Tinggal</span>
                    <span class="text-dark fw-medium">{{ $member->alamat }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Statistics and History -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-chart-simple text-success me-2"></i>Statistik Sirkulasi</h5>
            <div class="row g-3">
                <div class="col-6">
                    <div class="bg-primary-light p-3 rounded-3 border-start border-success border-4 text-center">
                        <span class="text-secondary small d-block mb-1">Buku Sedang Dipinjam</span>
                        <h3 class="fw-bold text-primary mb-0">{{ $totalPinjam }}</h3>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-danger-light p-3 rounded-3 border-start border-danger border-4 text-center">
                        <span class="text-secondary small d-block mb-1">Total Keterlambatan</span>
                        <h3 class="fw-bold text-danger mb-0">{{ $totalTerlambat }}</h3>
                    </div>
                </div>
                <div class="col-12">
                    <div class="bg-light p-3 rounded-3 border-start border-warning border-4 text-center">
                        <span class="text-secondary small d-block mb-1">Akumulasi denda tercatat</span>
                        <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h3>
                        <small class="text-secondary">Belum menunjukkan status pembayaran.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold text-dark mb-4 border-bottom pb-2"><i class="fa-solid fa-clock-rotate-left text-success me-2"></i>Riwayat Sirkulasi Buku</h5>
            <div class="table-responsive">
                <table class="table align-middle table-hover fs-7.5">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku / Eksemplar</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th class="d-none d-md-table-cell">Dikembalikan</th>
                            <th class="d-none d-lg-table-cell">Kondisi kembali</th>
                            <th>Status</th>
                            <th class="text-end">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse($riwayatPeminjaman as $borrowing)
                            @foreach($borrowing->details as $detail)
                                @php
                                    $returnRecord = $borrowing->returns->firstWhere('book_copy_id', $detail->book_copy_id);
                                    $displayStatus = $detail->status === 'Dipinjam' && \Carbon\Carbon::parse($borrowing->tanggal_jatuh_tempo)->isBefore(today()) ? 'Terlambat' : $detail->status;
                                @endphp
                                <tr>
                                    <td class="d-none d-md-table-cell">{{ $no++ }}</td>
                                    <td>
                                        <strong>{{ $detail->bookCopy?->book?->judul ?? 'Buku Terhapus' }}</strong><br>
                                        <span class="badge bg-light text-dark font-mono fs-8 border mt-1">{{ $detail->bookCopy?->kode_buku_copy ?? '-' }}</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($borrowing->tanggal_pinjam)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($borrowing->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                                    <td class="d-none d-md-table-cell">{{ $returnRecord ? \Carbon\Carbon::parse($returnRecord->tanggal_kembali)->format('d M Y') : '-' }}</td>
                                    <td class="d-none d-lg-table-cell">{{ $returnRecord?->kondisi_buku ?? '-' }}</td>
                                    <td>
                                        <span class="badge 
                                            {{ $displayStatus === 'Dipinjam' ? 'bg-primary-light text-primary' : '' }}
                                            {{ $displayStatus === 'Kembali' ? 'bg-success-light text-success' : '' }}
                                            {{ $displayStatus === 'Terlambat' ? 'bg-danger-light text-danger' : '' }}
                                        ">
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ $returnRecord ? 'Rp '.number_format($returnRecord->denda, 0, ',', '.') : '-' }}</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada riwayat transaksi sirkulasi untuk anggota ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
