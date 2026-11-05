@extends('layouts.app')

@section('title', 'Pengaturan Sistem - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-sliders me-2"></i>Pengaturan Sistem</h4>
        <p class="text-secondary mb-0">Konfigurasi parameter operasional perpustakaan sekolah</p>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">Kebijakan Peminjaman</h5>
                
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label for="maks_buku_pinjam" class="form-label">Maksimal buku per anggota</label>
                            <input type="number" name="maks_buku_pinjam" id="maks_buku_pinjam" class="form-control @error('maks_buku_pinjam') is-invalid @enderror" value="{{ old('maks_buku_pinjam', $maksBukuPinjam) }}" min="1" max="50" required>
                            <small class="text-secondary">Termasuk semua buku yang belum dikembalikan (1–50).</small>
                            @error('maks_buku_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="lama_pinjam_hari" class="form-label">Lama pinjam maksimal (hari)</label>
                            <input type="number" name="lama_pinjam_hari" id="lama_pinjam_hari" class="form-control @error('lama_pinjam_hari') is-invalid @enderror" value="{{ old('lama_pinjam_hari', $lamaPinjamHari) }}" min="1" max="90" required>
                            <small class="text-secondary">Tanggal jatuh tempo boleh lebih cepat, maksimal 90 hari.</small>
                            @error('lama_pinjam_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3">Denda keterlambatan</h6>
                    
                    <!-- Toggle Fine Active -->
                    <div class="mb-4">
                        <label for="denda_aktif" class="form-label">Status Denda</label>
                        <select name="denda_aktif" id="denda_aktif" class="form-select @error('denda_aktif') is-invalid @enderror" required>
                            <option value="1" {{ $dendaAktif === '1' ? 'selected' : '' }}>Aktif (Kenakan Denda Keterlambatan)</option>
                            <option value="0" {{ $dendaAktif === '0' ? 'selected' : '' }}>Nonaktif (Bebaskan Denda Keterlambatan)</option>
                        </select>
                        <small class="text-secondary fs-8 mt-1 d-block">Jika dinonaktifkan, pengembalian yang terlambat tidak akan dikenakan nominal denda denda.</small>
                        @error('denda_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Fine nominal per day -->
                    <div class="mb-4" id="dendaNominalWrapper">
                        <label for="denda_nominal" class="form-label">Nominal Denda Per Hari (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-semibold">Rp</span>
                            <input type="number" name="denda_nominal" id="denda_nominal" class="form-control fw-bold text-danger @error('denda_nominal') is-invalid @enderror" value="{{ old('denda_nominal', $dendaNominal) }}" min="0" required>
                        </div>
                        <small class="text-secondary fs-8 mt-1 d-block">Denda dihitung per buku per hari keterlambatan sejak tanggal jatuh tempo.</small>
                        @error('denda_nominal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold">
                        <i class="fa-solid fa-save me-2"></i>Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Info box -->
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-light">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>Aturan Penghitungan Denda</h5>
            <div class="text-secondary small" style="line-height: 1.6;">
                <p>Kebijakan yang ditetapkan berlaku untuk transaksi baru. Perubahan tidak mengubah transaksi yang sudah berjalan.</p>
                <p>Saat denda aktif:</p>
                <ul>
                    <li>Denda secara otomatis dikalkulasikan di halaman <strong>Pengembalian</strong> ketika buku copy di-scan.</li>
                    <li>Rumus denda: <br><code class="bg-white p-1 rounded font-mono border">Denda = Jumlah Hari Terlambat x Tarif Denda Per Hari</code></li>
                    <li>Sistem tidak menagih denda dari anggota secara terpisah di basis data. Denda dicatat di setiap transaksi pengembalian untuk kebutuhan pelaporan sirkulasi bulanan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dendaAktif = document.getElementById('denda_aktif');
        const dendaNominalWrapper = document.getElementById('dendaNominalWrapper');
        const dendaNominalInput = document.getElementById('denda_nominal');

        function toggleNominal() {
            if (dendaAktif.value === '1') {
                dendaNominalWrapper.classList.remove('d-none');
                dendaNominalInput.setAttribute('required', 'required');
            } else {
                dendaNominalWrapper.classList.add('d-none');
                dendaNominalInput.removeAttribute('required');
            }
        }

        dendaAktif.addEventListener('change', toggleNominal);
        toggleNominal(); // run initially
    });
</script>
@endsection
