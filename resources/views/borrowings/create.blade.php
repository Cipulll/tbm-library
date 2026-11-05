@extends('layouts.app')

@section('title', 'Peminjaman Baru - TBM Bale Aksara')

@section('styles')
<style>
    #reader {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
        border: 2px dashed #15803d;
        border-radius: 12px;
        overflow: hidden;
    }
    #reader video {
        border-radius: 8px;
    }
    .scan-btn-toggle {
        cursor: pointer;
    }
</style>
@endsection

@section('page_title', 'Peminjaman Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('borrowings.index') }}" class="text-success text-decoration-none">Peminjaman</a></li>
    <li class="breadcrumb-item active" aria-current="page">Peminjaman Baru</li>
@endsection

@section('page_actions')
    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary rounded-3 fs-7">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')

<!-- Errors Alert -->
@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}
    </div>
@endif

<form action="{{ route('borrowings.store') }}" method="POST" id="borrowForm" class="h-100">
    @csrf

    <div class="row g-4">
        <!-- Transaction Configuration & Member Details -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">
                        <i class="fa-solid fa-file-invoice text-success me-1"></i> Informasi Transaksi
                    </h5>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-3">
                        <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                        <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                        @error('tanggal_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Jatuh Tempo -->
                    <div class="mb-3">
                        <label for="tanggal_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo (Batas Kembali)</label>
                        <input type="date" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', date('Y-m-d', strtotime("+{$loanPeriodDays} days"))) }}" required>
                        <small class="text-secondary">Maksimal {{ $loanPeriodDays }} hari sesuai kebijakan perpustakaan.</small>
                        @error('tanggal_jatuh_tempo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Member Selection -->
                    <div class="mb-3">
                        <label for="member_id" class="form-label">Pilih Anggota</label>
                        <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id" required>
                            <option value="" disabled selected>Pilih Anggota Aktif</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" data-no="{{ $member->nomor_anggota }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->nama }} ({{ $member->nomor_anggota }})
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan sirkulasi jika diperlukan">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Book Selection & Cart Table -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column h-100">
                    <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">
                        <i class="fa-solid fa-book-open text-success me-1"></i> Buku yang Akan Dipinjam
                    </h5>

                    <!-- Manual Book Picker -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-bold">1. Pilih Judul Buku</label>
                            <select class="form-select" id="bookSelect">
                                <option value="" disabled selected>Pilih Buku dari Katalog</option>
                                @foreach($books as $b)
                                    <option value="{{ $b->id }}">{{ $b->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-bold">2. Pilih Eksemplar Fisik</label>
                            <select class="form-select" id="bookCopySelect" disabled>
                                <option value="" disabled selected>Pilih Eksemplar</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2 d-grid align-items-end">
                            <button type="button" class="btn btn-secondary rounded-3" id="btnAddBook" style="height: 38px;" disabled>
                                <i class="fa-solid fa-plus me-1"></i>Pilih
                            </button>
                        </div>
                    </div>

                    <!-- Borrow Cart Table -->
                    <div class="table-responsive flex-grow-1" style="min-height: 200px;">
                        <table class="table align-middle table-hover" id="borrowTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Buku Copy</th>
                                    <th>Nomor Inventaris</th>
                                    <th>Judul Buku</th>
                                    <th class="text-center" style="width: 80px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="borrowCartBody">
                                <tr id="emptyCartRow">
                                    <td colspan="4" class="text-center py-5 text-secondary small">
                                        <i class="fa-solid fa-book-medical fs-2 mb-2 d-block"></i>
                                        Belum ada buku terpilih. Silakan pilih buku dari menu pilihan di atas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Submission -->
                    <div class="border-top pt-3 d-flex justify-content-end gap-2 mt-auto">
                        <button type="button" class="btn btn-light" onclick="window.history.back()">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">Proses Peminjaman</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const cartBody = document.getElementById('borrowCartBody');
        const emptyRow = document.getElementById('emptyCartRow');
        const bookSelect = document.getElementById('bookSelect');
        const bookCopySelect = document.getElementById('bookCopySelect');
        const btnAddBook = document.getElementById('btnAddBook');
        const memberSelect = document.getElementById('member_id');
        
        // Track added copies
        const addedCopyIds = new Set();

        // 1. AJAX load copies on book select
        bookSelect.addEventListener('change', function() {
            const bookId = this.value;
            if (!bookId) return;

            bookCopySelect.disabled = true;
            bookCopySelect.innerHTML = '<option value="" disabled selected>Memuat eksemplar...</option>';
            btnAddBook.disabled = true;

            fetch(`/borrowings/books/${bookId}/copies`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.copies.length > 0) {
                        bookCopySelect.innerHTML = '<option value="" disabled selected>Pilih Nomor Eksemplar</option>';
                        let hasAvailable = false;
                        data.copies.forEach(copy => {
                            // Only display available copies that aren't already added to checkout list
                            if (copy.status === 'Tersedia' && !addedCopyIds.has(copy.id.toString()) && !addedCopyIds.has(copy.id)) {
                                const option = document.createElement('option');
                                option.value = copy.id;
                                option.setAttribute('data-copy-code', copy.kode_buku_copy);
                                option.setAttribute('data-inv', copy.nomor_inventaris);
                                option.setAttribute('data-judul', bookSelect.options[bookSelect.selectedIndex].text);
                                option.textContent = `[${copy.kode_buku_copy}] - Inv: ${copy.nomor_inventaris}`;
                                bookCopySelect.appendChild(option);
                                hasAvailable = true;
                            }
                        });
                        
                        if (hasAvailable) {
                            bookCopySelect.disabled = false;
                            btnAddBook.disabled = false;
                        } else {
                            bookCopySelect.innerHTML = '<option value="" disabled selected>Semua eksemplar sedang dipilih/tidak tersedia</option>';
                        }
                    } else {
                        bookCopySelect.innerHTML = '<option value="" disabled selected>Tidak ada eksemplar tersedia</option>';
                    }
                })
                .catch(err => {
                    console.error("Error loading copies:", err);
                    bookCopySelect.innerHTML = '<option value="" disabled selected>Gagal memuat eksemplar</option>';
                });
        });

        // 2. Add Book Copy to Cart Helper
        function addToCart(copyId, copyCode, invNo, judul) {
            // Remove empty row
            if (emptyRow && emptyRow.parentNode) {
                emptyRow.remove();
            }

            addedCopyIds.add(copyId);

            const row = document.createElement('tr');
            row.id = `cart-row-${copyId}`;
            row.innerHTML = `
                <td>
                    <span class="font-mono text-dark fw-bold small">${copyCode}</span>
                    <input type="hidden" name="copy_ids[]" value="${copyId}">
                </td>
                <td><span class="font-mono text-secondary small">${invNo}</span></td>
                <td>
                    <h6 class="mb-0 text-dark small">${judul}</h6>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 btn-remove" data-id="${copyId}">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </td>
            `;

            cartBody.appendChild(row);

            // Bind Remove Action
            row.querySelector('.btn-remove').addEventListener('click', function() {
                const idToRemove = this.getAttribute('data-id');
                document.getElementById(`cart-row-${idToRemove}`).remove();
                addedCopyIds.delete(idToRemove);
                addedCopyIds.delete(parseInt(idToRemove));

                if (addedCopyIds.size === 0) {
                    cartBody.appendChild(emptyRow);
                }
                
                // Trigger refresh copies dropdown if current book is selected
                if (bookSelect.value) {
                    bookSelect.dispatchEvent(new Event('change'));
                }
            });

            // Show Toast Success
            Swal.fire({
                icon: 'success',
                title: 'Buku Ditambahkan',
                text: `${judul} berhasil dimasukkan ke daftar`,
                timer: 1500,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
            
            // Refresh copies list to prevent double adding
            bookSelect.dispatchEvent(new Event('change'));
        }

        // 3. Add Book manually via picker
        btnAddBook.addEventListener('click', function() {
            const selectedVal = bookCopySelect.value;
            if (!selectedVal) {
                Swal.fire({ icon: 'warning', title: 'Pilih Buku', text: 'Pilih salah satu eksemplar terlebih dahulu.' });
                return;
            }

            const option = bookCopySelect.options[bookCopySelect.selectedIndex];
            const copyId = option.value;
            const copyCode = option.getAttribute('data-copy-code');
            const invNo = option.getAttribute('data-inv');
            const judul = option.getAttribute('data-judul');

            addToCart(copyId, copyCode, invNo, judul);
        });
    });
</script>
@endsection
