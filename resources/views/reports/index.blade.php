@extends('layouts.app')

@section('title', 'Cetak Laporan - TBM Bale Aksara')

@section('page_title', 'Laporan TBM')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
@endsection

@section('content')

<div class="row">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">Filter Dokumen Laporan</h5>
                
                <form action="{{ route('reports.export') }}" method="GET" target="_blank" id="reportForm">
                    <!-- Report Type -->
                    <div class="mb-3">
                        <label for="type" class="form-label fw-bold small">Jenis Laporan</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="" disabled selected>Pilih Jenis Laporan</option>
                            <optgroup label="Data Inventaris Buku">
                                <option value="books" data-date="0">Semua Katalog Buku</option>
                                <option value="books_available" data-date="0">Buku Berstatus Tersedia</option>
                                <option value="books_borrowed" data-date="0">Buku Sedang Dipinjam</option>
                                <option value="books_damaged" data-date="0">Buku Rusak / Rusak Fisik</option>
                                <option value="books_lost" data-date="0">Buku Berstatus Hilang</option>
                            </optgroup>
                            <optgroup label="Data Anggota">
                                <option value="members" data-date="0">Semua Data Anggota</option>
                            </optgroup>
                            <optgroup label="Data Sirkulasi Transaksi">
                                <option value="borrowings" data-date="1">Log Transaksi Peminjaman</option>
                                <option value="returns" data-date="1">Log Transaksi Pengembalian</option>
                                <option value="overdue" data-date="0">Daftar Buku Terlambat Kembali</option>
                                <option value="fines" data-date="1">Laporan Denda Sirkulasi</option>
                                <option value="monthly_stats" data-date="0">Statistik Bulanan (1 Tahun)</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Date Range (Conditional) -->
                    <div class="mb-3 d-none" id="dateRangeWrapper">
                        <label class="form-label fw-bold small">Rentang Tanggal Transaksi</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ date('Y-m-01') }}">
                                <small class="text-secondary fs-8 mt-1 d-block">Tanggal Awal</small>
                            </div>
                            <div class="col-6">
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ date('Y-m-d') }}">
                                <small class="text-secondary fs-8 mt-1 d-block">Tanggal Akhir</small>
                            </div>
                        </div>
                    </div>

                    <!-- Extra Contextual Filters -->
                    <div class="row g-3 mb-4">
                        <!-- Genre Filter -->
                        <div class="col-12 col-md-6 d-none" id="genreFilterWrapper">
                            <label for="genre_id" class="form-label fw-bold small">Kategori / Genre</label>
                            <select name="genre_id" id="genre_id" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($genres as $genre)
                                    <option value="{{ $genre->id }}">{{ $genre->nama_genre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Rack Filter -->
                        <div class="col-12 col-md-6 d-none" id="rackFilterWrapper">
                            <label for="rack_id" class="form-label fw-bold small">Rak Buku</label>
                            <select name="rack_id" id="rack_id" class="form-select">
                                <option value="">Semua Rak</option>
                                @foreach($racks as $rack)
                                    <option value="{{ $rack->id }}">{{ $rack->nama_rak }} ({{ $rack->kode_rak }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Member Filter -->
                        <div class="col-12 col-md-6 d-none" id="memberFilterWrapper">
                            <label for="member_id" class="form-label fw-bold small">Pilih Anggota</label>
                            <select name="member_id" id="member_id" class="form-select">
                                <option value="">Semua Anggota</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->nomor_anggota }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status/Kondisi Filter -->
                        <div class="col-12 col-md-6 d-none" id="statusFilterWrapper">
                            <label for="status" class="form-label fw-bold small">Status / Kondisi</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Semua Status/Kondisi</option>
                            </select>
                        </div>
                    </div>

                    <!-- Format Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Format Dokumen Output</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" id="formatPdf" value="pdf" checked>
                                <label class="form-check-label text-dark" for="formatPdf">
                                    <i class="fa-solid fa-file-pdf text-danger me-1"></i>Dokumen PDF (.pdf)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" id="formatExcel" value="excel">
                                <label class="form-check-label text-dark" for="formatExcel">
                                    <i class="fa-solid fa-file-excel text-success me-1"></i>Spreadsheet Excel (.xlsx)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold">
                        <i class="fa-solid fa-cloud-arrow-down me-2"></i>Ekspor Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Explanatory Side Card -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-light">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-circle-question text-primary me-2"></i>Petunjuk Penggunaan</h5>
            <div class="d-flex flex-column gap-3 text-secondary small" style="line-height: 1.6;">
                <div class="d-flex gap-3">
                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 25px; height: 25px; min-width: 25px;">1</span>
                    <p class="mb-0">Pilih <strong>Jenis Laporan</strong> sesuai dengan data TBM yang ingin diekspor.</p>
                </div>
                <div class="d-flex gap-3">
                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 25px; height: 25px; min-width: 25px;">2</span>
                    <p class="mb-0">Filter tambahan (seperti Kategori, Rak, Anggota, atau Status) akan muncul secara otomatis sesuai dengan jenis laporan yang Anda pilih.</p>
                </div>
                <div class="d-flex gap-3">
                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 25px; height: 25px; min-width: 25px;">3</span>
                    <p class="mb-0">Gunakan format <strong>PDF</strong> untuk cetakan kop surat Yayasan MUN resmi, atau format <strong>Excel</strong> jika ingin mengolah datanya kembali secara manual.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const typeSelect = document.getElementById('type');
        const dateRangeWrapper = document.getElementById('dateRangeWrapper');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

        const genreFilterWrapper = document.getElementById('genreFilterWrapper');
        const rackFilterWrapper = document.getElementById('rackFilterWrapper');
        const memberFilterWrapper = document.getElementById('memberFilterWrapper');
        const statusFilterWrapper = document.getElementById('statusFilterWrapper');
        const statusSelect = document.getElementById('status');

        typeSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const type = this.value;
            const requiresDate = selectedOption.getAttribute('data-date') === '1';

            // Toggle date range
            if (requiresDate) {
                dateRangeWrapper.classList.remove('d-none');
                startDateInput.setAttribute('required', 'required');
                endDateInput.setAttribute('required', 'required');
            } else {
                dateRangeWrapper.classList.add('d-none');
                startDateInput.removeAttribute('required');
                endDateInput.removeAttribute('required');
            }

            // Hide all filter wrappers by default
            genreFilterWrapper.classList.add('d-none');
            rackFilterWrapper.classList.add('d-none');
            memberFilterWrapper.classList.add('d-none');
            statusFilterWrapper.classList.add('d-none');
            statusSelect.innerHTML = '<option value="">Semua Status/Kondisi</option>';

            // Show appropriate wrappers
            if (['books', 'books_available', 'books_borrowed', 'books_damaged', 'books_lost', 'borrowings', 'returns', 'overdue', 'fines'].includes(type)) {
                genreFilterWrapper.classList.remove('d-none');
                rackFilterWrapper.classList.remove('d-none');
            }

            if (['borrowings', 'returns', 'overdue', 'fines'].includes(type)) {
                memberFilterWrapper.classList.remove('d-none');
            }

            if (type === 'books') {
                statusFilterWrapper.classList.remove('d-none');
                statusSelect.innerHTML = `
                    <option value="">Semua Status</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Rusak">Rusak</option>
                    <option value="Hilang">Hilang</option>
                    <option value="Perbaikan">Dalam Perbaikan</option>
                `;
            } else if (type === 'members') {
                statusFilterWrapper.classList.remove('d-none');
                statusSelect.innerHTML = `
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                `;
            } else if (type === 'borrowings') {
                statusFilterWrapper.classList.remove('d-none');
                statusSelect.innerHTML = `
                    <option value="">Semua Status</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Kembali">Kembali</option>
                    <option value="Terlambat">Terlambat</option>
                `;
            } else if (type === 'returns') {
                statusFilterWrapper.classList.remove('d-none');
                statusSelect.innerHTML = `
                    <option value="">Semua Kondisi Kembali</option>
                    <option value="Sangat Baik">Sangat Baik</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                    <option value="Hilang">Hilang</option>
                `;
            }
        });
    });
</script>
@endsection
