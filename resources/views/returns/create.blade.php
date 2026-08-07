@extends('layouts.app')

@section('title', 'Transaksi Pengembalian - TBM Bale Aksara')

@section('page_title', 'Pengembalian Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('returns.index') }}" class="text-success text-decoration-none">Pengembalian</a></li>
    <li class="breadcrumb-item active" aria-current="page">Pengembalian Baru</li>
@endsection

@section('page_actions')
    <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary rounded-3 fs-7">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')

<div class="row g-4">
    <!-- Selection Side -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-hand-holding-hand text-success me-2"></i>Pilih Peminjaman</h5>
                <p class="text-secondary small mb-4">Pilih transaksi peminjaman aktif untuk melihat daftar buku yang dipinjam oleh anggota tersebut.</p>
                
                <div class="text-start mb-3">
                    <label for="borrowingSelect" class="form-label fw-semibold text-secondary small">Transaksi Peminjaman Aktif</label>
                    <select class="form-select border-2 rounded-3" id="borrowingSelect">
                        <option value="" disabled selected>-- Pilih Anggota / Transaksi --</option>
                        @foreach($activeBorrowings as $borrowing)
                            <option value="{{ $borrowing->id }}">
                                {{ $borrowing->member->nama }} ({{ $borrowing->member->nomor_anggota }}) - {{ \Carbon\Carbon::parse($borrowing->tanggal_pinjam)->format('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mt-4 text-start bg-light p-3 border rounded-3 fs-8">
                    <h6 class="fw-bold text-dark mb-1 fs-7.5"><i class="fa-solid fa-info-circle me-1 text-success"></i>Informasi:</h6>
                    <p class="mb-0 text-secondary">Hanya transaksi dengan status <strong>Dipinjam</strong> atau <strong>Terlambat</strong> yang muncul pada daftar ini.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Loan details and return actions -->
    <div class="col-12 col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">Informasi Pengembalian</h5>

                <!-- Loader -->
                <div id="loader" class="d-none text-center py-5">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-secondary small mt-2">Mencari data transaksi aktif...</p>
                </div>

                <!-- Empty State -->
                <div id="empty-state" class="text-center py-5 text-secondary">
                    <i class="fa-solid fa-book-open-reader fs-1 mb-2 text-success opacity-50"></i>
                    <p class="mb-0">Silakan pilih transaksi peminjaman di sebelah kiri untuk memproses pengembalian.</p>
                </div>

                <!-- Return Form Details (Initially hidden) -->
                <form action="{{ route('returns.store') }}" method="POST" id="returnForm" class="d-none">
                    @csrf
                    
                    <!-- Hidden input for borrowing ID -->
                    <input type="hidden" name="borrowing_id" id="form_borrowing_id">

                    <!-- Borrower Details -->
                    <div class="row g-3 bg-light p-3 border rounded-3 mb-4">
                        <div class="col-6 col-md-4">
                            <span class="text-secondary small d-block">Nama Anggota</span>
                            <strong class="text-dark d-block text-truncate" id="info_member_name">-</strong>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="text-secondary small d-block">No Anggota</span>
                            <strong class="text-dark font-mono fs-7.5 d-block" id="info_member_no">-</strong>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="text-secondary small d-block">Kelas</span>
                            <strong class="text-dark d-block" id="info_member_class">-</strong>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="text-secondary small d-block">Tanggal Pinjam</span>
                            <span class="text-dark fw-medium" id="info_date_borrowed">-</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="text-secondary small d-block">Jatuh Tempo</span>
                            <span class="text-danger fw-bold" id="info_date_due">-</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="text-secondary small d-block">Keterlambatan</span>
                            <span class="badge bg-success-light text-success border border-success px-2.5 py-1.5" id="info_overdue">-</span>
                        </div>
                    </div>

                    <!-- Return Input Date -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="tanggal_kembali" class="form-label small fw-bold">Tanggal Kembali</label>
                            <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" value="{{ date('Y-m-d') }}" required onchange="recalculateFines()">
                        </div>
                    </div>

                    <!-- Borrowed Books Table checklist -->
                    <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-book-open text-success me-2"></i>Daftar Buku Yang Dipinjam</h6>
                    <div class="table-responsive border rounded-3 mb-4">
                        <table class="table align-middle table-hover mb-0" style="min-width: 700px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 50px;">
                                        <input type="checkbox" class="form-check-input" id="checkAllBooks" checked>
                                    </th>
                                    <th>Detail Buku</th>
                                    <th style="width: 170px;">Kondisi Buku</th>
                                    <th style="width: 140px;">Denda (Rp)</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody id="borrowedBooksBody">
                                <!-- Populated dynamically by JS -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Grand Total Fine -->
                    <div class="d-flex justify-content-between align-items-center bg-light p-3 border rounded-3 mb-4">
                        <span class="text-secondary fw-semibold">Total Denda yang Harus Dibayar:</span>
                        <h4 class="fw-bold text-danger mb-0">Rp <span id="totalDendaDisplay">0</span></h4>
                    </div>

                    <!-- Footer Buttons -->
                    <div class="border-top pt-3 d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light" id="btnCancel">Reset</button>
                        <button type="submit" class="btn btn-success text-white rounded-3 px-4 fw-bold">Konfirmasi Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let rawJatuhTempo = null;
    let activeBorrowingData = null;

    document.addEventListener("DOMContentLoaded", function() {
        const borrowingSelect = document.getElementById('borrowingSelect');
        const emptyState = document.getElementById('empty-state');
        const loader = document.getElementById('loader');
        const returnForm = document.getElementById('returnForm');

        // Form Fields
        const formBorrowingId = document.getElementById('form_borrowing_id');
        const tanggalKembali = document.getElementById('tanggal_kembali');

        // Info Fields
        const infoMemberName = document.getElementById('info_member_name');
        const infoMemberNo = document.getElementById('info_member_no');
        const infoMemberClass = document.getElementById('info_member_class');
        const infoDateBorrowed = document.getElementById('info_date_borrowed');
        const infoDateDue = document.getElementById('info_date_due');
        const infoOverdue = document.getElementById('info_overdue');

        const borrowedBooksBody = document.getElementById('borrowedBooksBody');
        const checkAllBooks = document.getElementById('checkAllBooks');
        const totalDendaDisplay = document.getElementById('totalDendaDisplay');

        const btnCancel = document.getElementById('btnCancel');

        // 1. Fetch details on borrowing select
        borrowingSelect.addEventListener('change', function() {
            const borrowingId = this.value;
            if (!borrowingId) return;

            emptyState.classList.remove('d-none');
            returnForm.classList.add('d-none');
            loader.classList.remove('d-none');

            fetch(`/returns/borrowings/${borrowingId}`)
                .then(res => res.json())
                .then(data => {
                    loader.classList.add('d-none');
                    if (data.success) {
                        activeBorrowingData = data;
                        
                        // Populate IDs
                        formBorrowingId.value = data.borrowing.id;

                        // Populate info
                        infoMemberName.textContent = data.member.nama;
                        infoMemberNo.textContent = data.member.nomor_anggota;
                        infoMemberClass.textContent = data.member.kelas || '-';
                        infoDateBorrowed.textContent = data.borrowing.tanggal_pinjam;
                        infoDateDue.textContent = data.borrowing.tanggal_jatuh_tempo;

                        rawJatuhTempo = data.borrowing.raw_jatuh_tempo;

                        // Populate Table
                        borrowedBooksBody.innerHTML = '';
                        data.details.forEach((detail, index) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="ps-3">
                                    <input type="checkbox" class="form-check-input book-checkbox" name="items[${index}][returned]" value="1" checked onchange="updateGrandTotal()">
                                    <input type="hidden" name="items[${index}][book_copy_id]" value="${detail.book_copy_id}">
                                    <input type="hidden" name="items[${index}][detail_id]" value="${detail.id}">
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark d-block">${detail.book_copy.book.judul}</span>
                                    <span class="badge bg-light text-secondary border font-mono fs-8.5 mt-1">[${detail.book_copy.kode_buku_copy}] - Inv: ${detail.book_copy.nomor_inventaris}</span>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm border-2 rounded-2" name="items[${index}][kondisi_buku]" required>
                                        <option value="Baik" selected>Baik (Tersedia)</option>
                                        <option value="Sangat Baik">Sangat Baik (Tersedia)</option>
                                        <option value="Rusak Ringan">Rusak Ringan (Rusak)</option>
                                        <option value="Rusak Berat">Rusak Berat (Rusak)</option>
                                        <option value="Hilang">Hilang (Hilang)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm fw-bold text-danger book-denda" name="items[${index}][denda]" value="0" min="0" required oninput="updateGrandTotal()">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="items[${index}][catatan]" placeholder="Keterangan denda/fisik">
                                </td>
                            `;
                            borrowedBooksBody.appendChild(row);
                        });

                        // Trigger recalculation
                        recalculateFines();

                        emptyState.classList.add('d-none');
                        returnForm.classList.remove('d-none');
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Gagal memuat data peminjaman.' });
                    }
                })
                .catch(err => {
                    loader.classList.add('d-none');
                    console.error(err);
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan sistem saat memuat data.' });
                });
        });

        // 2. Select All Checkboxes toggle
        checkAllBooks.addEventListener('change', function() {
            const isChecked = this.checked;
            document.querySelectorAll('.book-checkbox').forEach(cb => {
                cb.checked = isChecked;
            });
            updateGrandTotal();
        });

        // 3. Recalculate fines for each book dynamically
        window.recalculateFines = function() {
            if (!rawJatuhTempo || !activeBorrowingData) return;

            const dueDate = new Date(rawJatuhTempo);
            dueDate.setHours(0,0,0,0);
            const returnDate = new Date(tanggalKembali.value);
            returnDate.setHours(0,0,0,0);

            let diffDays = 0;
            let dendaPerBook = 0;

            if (returnDate > dueDate) {
                const diffTime = Math.abs(returnDate - dueDate);
                diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                infoOverdue.innerHTML = `<i class="fa-solid fa-clock me-1"></i>Terlambat ${diffDays} Hari`;
                infoOverdue.className = "badge bg-danger-light text-danger border border-danger px-2.5 py-1.5";
                
                // Calculate denda per book copy using settings
                if (activeBorrowingData.denda_aktif) {
                    dendaPerBook = diffDays * activeBorrowingData.denda_per_hari;
                }
            } else {
                infoOverdue.innerHTML = `<i class="fa-solid fa-circle-check me-1"></i>Tepat Waktu`;
                infoOverdue.className = "badge bg-success-light text-success border border-success px-2.5 py-1.5";
            }

            // Set denda for each book copy input
            document.querySelectorAll('.book-denda').forEach(input => {
                input.value = dendaPerBook;
            });

            updateGrandTotal();
        };

        // 4. Sum up only the checked rows for grand total display
        window.updateGrandTotal = function() {
            let total = 0;
            const rows = borrowedBooksBody.querySelectorAll('tr');
            
            rows.forEach(row => {
                const cb = row.querySelector('.book-checkbox');
                const dendaInput = row.querySelector('.book-denda');
                if (cb && cb.checked && dendaInput) {
                    total += parseInt(dendaInput.value) || 0;
                }
            });

            totalDendaDisplay.textContent = total.toLocaleString('id-ID');
        };

        // Cancel / Reset button
        btnCancel.addEventListener('click', function() {
            returnForm.classList.add('d-none');
            emptyState.classList.remove('d-none');
            borrowingSelect.value = '';
            borrowedBooksBody.innerHTML = '';
        });
    });
</script>
@endsection
