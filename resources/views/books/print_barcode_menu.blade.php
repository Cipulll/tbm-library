@extends('layouts.app')

@section('title', 'Cetak Label Buku - TBM Bale Aksara')

@section('page_title', 'Cetak Label Buku')

@section('page_subtitle', 'Cetak label kombo 2-in-1 (spine label & info slip) untuk fisik buku di rak')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="text-primary text-decoration-none">Katalog Buku</a></li>
    <li class="breadcrumb-item active" aria-current="page">Cetak Label Buku</li>
@endsection

@section('page_actions')
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2 fs-7">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('books.print-barcode-action') }}" method="POST" target="_blank" id="printForm">
                    @csrf

                    <!-- 1. Label Size Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-3"><i class="fa-solid fa-arrows-left-right text-primary me-2"></i>1. Pilih Ukuran Label</label>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <input type="radio" class="btn-check" name="size" id="size1" value="50x25" checked>
                                <label class="btn btn-outline-primary w-100 p-3 rounded-3 text-start" for="size1">
                                    <span class="d-block fw-bold mb-1">50 x 25 mm</span>
                                    <span class="text-secondary small d-block">Ukuran kecil, hemat tempat. Berisi Logo, Nama TBM, KKN 143 UIN SAIZU, Kode Buku & Label Call Number.</span>
                                </label>
                            </div>
                            <div class="col-12 col-md-4">
                                <input type="radio" class="btn-check" name="size" id="size2" value="70x35">
                                <label class="btn btn-outline-primary w-100 p-3 rounded-3 text-start" for="size2">
                                    <span class="d-block fw-bold mb-1">70 x 35 mm</span>
                                    <span class="text-secondary small d-block">Ukuran sedang, direkomendasikan. Berisi Logo, Nama TBM, KKN 143 UIN SAIZU, Judul Buku, Call Number, Kode & No. Inventaris.</span>
                                </label>
                            </div>
                            <div class="col-12 col-md-4">
                                <input type="radio" class="btn-check" name="size" id="size3" value="A4">
                                <label class="btn btn-outline-primary w-100 p-3 rounded-3 text-start" for="size3">
                                    <span class="d-block fw-bold mb-1">A4 Multi Label</span>
                                    <span class="text-secondary small d-block">Lembaran kertas A4 grid untuk dicetak sekaligus pada kertas stiker. Berisi 24 label per halaman.</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Scope Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-3"><i class="fa-solid fa-filter text-primary me-2"></i>2. Pilih Ruang Lingkup Buku</label>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="scope" id="scopeAll" value="all" checked>
                                <label class="btn btn-outline-secondary w-100 py-2.5 rounded-3" for="scopeAll">
                                    Cetak Semua Buku
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="scope" id="scopeSelected" value="selected">
                                <label class="btn btn-outline-secondary w-100 py-2.5 rounded-3" for="scopeSelected">
                                    Pilih Buku Tertentu
                                </label>
                            </div>
                        </div>

                        <!-- Book Selector List (visible when scope = selected) -->
                        <div id="bookSelectorSection" class="border rounded-3 p-3 bg-light" style="display: none; max-height: 400px; overflow-y: auto;">
                            <!-- Search filter input -->
                            <div class="mb-3">
                                <div class="input-group input-group-sm shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 text-secondary"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input type="text" id="searchBookSelector" class="form-control border-start-0" placeholder="Ketik judul, kode buku, atau nomor/kode eksemplar...">
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="fw-semibold text-secondary small">Daftar Buku & Eksemplar</span>
                                <div>
                                    <button type="button" class="btn btn-xs btn-outline-primary" id="btnSelectAll">Pilih Semua</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary" id="btnUnselectAll">Hapus Semua</button>
                                </div>
                            </div>
                            
                            <div id="bookItemsContainer">
                                @foreach($books as $book)
                                    @if($book->copies->count() > 0)
                                        <div class="mb-3 border-bottom pb-2 book-item" data-title="{{ $book->judul }}" data-code="{{ $book->kode_buku }}">
                                            <div class="fw-bold text-dark small mb-1">{{ $book->judul }} ({{ $book->kode_buku }})</div>
                                            <div class="row mt-1 px-2">
                                                @foreach($book->copies as $copy)
                                                    <div class="col-6 col-md-4 mb-1 copy-item" data-copy-code="{{ $copy->kode_buku_copy }}" data-copy-no="{{ $copy->nomor_eksemplar }}">
                                                        <div class="form-check">
                                                            <input class="form-check-input copy-checkbox" type="checkbox" name="copy_ids[]" value="{{ $copy->id }}" id="copyCheck{{ $copy->id }}">
                                                            <label class="form-check-label font-mono small text-secondary" for="copyCheck{{ $copy->id }}">
                                                                {{ $copy->nomor_eksemplar }} ({{ $copy->kode_buku_copy }})
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="text-end pt-2 border-top">
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3">
                            <i class="fa-solid fa-print me-2"></i>Buka Halaman Cetak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const scopeAll = document.getElementById('scopeAll');
        const scopeSelected = document.getElementById('scopeSelected');
        const bookSelectorSection = document.getElementById('bookSelectorSection');
        const copyCheckboxes = document.querySelectorAll('.copy-checkbox');
        
        const toggleSelector = () => {
            if (scopeSelected.checked) {
                bookSelectorSection.style.display = 'block';
            } else {
                bookSelectorSection.style.display = 'none';
            }
        };

        scopeAll.addEventListener('change', toggleSelector);
        scopeSelected.addEventListener('change', toggleSelector);

        // Select All / Unselect All (only for currently visible/filtered checkboxes!)
        document.getElementById('btnSelectAll').addEventListener('click', function() {
            const visibleCheckboxes = bookSelectorSection.querySelectorAll('.book-item[style*="display: block"] .copy-checkbox, .book-item:not([style*="display: none"]) .copy-checkbox');
            if (visibleCheckboxes.length > 0) {
                visibleCheckboxes.forEach(cb => cb.checked = true);
            } else {
                copyCheckboxes.forEach(cb => cb.checked = true);
            }
        });

        document.getElementById('btnUnselectAll').addEventListener('click', function() {
            copyCheckboxes.forEach(cb => cb.checked = false);
        });

        // Instant typing search filter logic
        const searchInput = document.getElementById('searchBookSelector');
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const bookItems = document.querySelectorAll('.book-item');
            
            bookItems.forEach(item => {
                const title = item.getAttribute('data-title').toLowerCase();
                const code = item.getAttribute('data-code').toLowerCase();
                const copyItems = item.querySelectorAll('.copy-item');
                
                let anyCopyMatches = false;
                
                copyItems.forEach(copy => {
                    const copyCode = copy.getAttribute('data-copy-code').toLowerCase();
                    const copyNo = copy.getAttribute('data-copy-no').toLowerCase();
                    
                    // Filter check
                    if (copyCode.includes(query) || copyNo.includes(query) || title.includes(query) || code.includes(query)) {
                        copy.style.display = 'block';
                        anyCopyMatches = true;
                    } else {
                        copy.style.display = 'none';
                    }
                });
                
                // Show or hide parent book item
                if (title.includes(query) || code.includes(query) || anyCopyMatches) {
                    item.style.setProperty('display', 'block', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        });

        // Form Validation on submit
        document.getElementById('printForm').addEventListener('submit', function(e) {
            if (scopeSelected.checked) {
                const checkedCount = document.querySelectorAll('.copy-checkbox:checked').length;
                if (checkedCount === 0) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Pilih minimal 1 eksemplar buku untuk dicetak.',
                        confirmButtonColor: '#15803d'
                    });
                }
            }
        });
    });
</script>
@endsection
