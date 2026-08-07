@extends('layouts.app')

@section('title', 'Kelola Rak Buku - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-border-all me-2"></i>Rak Buku</h4>
        <p class="text-secondary mb-0">Master data penempatan fisik rak buku perpustakaan</p>
    </div>
    <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#addRackModal">
        <i class="fa-solid fa-plus me-2"></i>Tambah Rak
    </button>
</div>

<!-- Alert Validation Errors -->
@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <h6 class="fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Gagal Menyimpan Data:</h6>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Kode Rak</th>
                        <th>Nama Rak</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th class="pe-4 text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($racks as $index => $rack)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">{{ $index + 1 }}</td>
                            <td><span class="badge bg-light text-dark border font-mono px-2 py-1">{{ $rack->kode_rak }}</span></td>
                            <td class="fw-semibold text-dark">{{ $rack->nama_rak }}</td>
                            <td class="text-secondary small"><i class="fa-solid fa-location-dot me-1 text-danger"></i>{{ $rack->lokasi }}</td>
                            <td class="text-secondary small">{{ $rack->keterangan ?? '-' }}</td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editRackModal{{ $rack->id }}">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <form action="{{ route('racks.destroy', $rack->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-confirm-text="Data rak ini akan dihapus dari sistem!">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-box-open fs-2 mb-2 d-block"></i>
                                Belum ada data rak.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Rack Modal -->
<div class="modal fade" id="addRackModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addRackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="addRackModalLabel">Tambah Rak Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('racks.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_rak" class="form-label">Kode Rak</label>
                        <input type="text" class="form-control font-mono" id="kode_rak" name="kode_rak" placeholder="Contoh: RAK-001" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_rak" class="form-label">Nama Rak</label>
                        <input type="text" class="form-control" id="nama_rak" name="nama_rak" placeholder="Contoh: Rak Novel" required>
                    </div>
                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Contoh: Lantai 1 - Baris A" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan tambahan"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Rak</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Edit Modals (Placed outside the table body loop to maintain valid HTML markup) -->
@foreach($racks as $rack)
<!-- Edit Rack Modal -->
                        <div class="modal fade" id="editRackModal{{ $rack->id }}" data-bs-backdrop="static" tabindex="-1" aria-labelledby="editRackModalLabel{{ $rack->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title fw-bold" id="editRackModalLabel{{ $rack->id }}">Edit Rak Buku</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('racks.update', $rack->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3 text-start">
                                                <label for="kode_rak{{ $rack->id }}" class="form-label">Kode Rak</label>
                                                <input type="text" class="form-control font-mono" id="kode_rak{{ $rack->id }}" name="kode_rak" value="{{ $rack->kode_rak }}" required>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="nama_rak{{ $rack->id }}" class="form-label">Nama Rak</label>
                                                <input type="text" class="form-control" id="nama_rak{{ $rack->id }}" name="nama_rak" value="{{ $rack->nama_rak }}" required>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="lokasi{{ $rack->id }}" class="form-label">Lokasi</label>
                                                <input type="text" class="form-control" id="lokasi{{ $rack->id }}" name="lokasi" value="{{ $rack->lokasi }}" required>
                                            </div>
                                            <div class="mb-3 text-start">
                                                <label for="keterangan{{ $rack->id }}" class="form-label">Keterangan</label>
                                                <textarea class="form-control" id="keterangan{{ $rack->id }}" name="keterangan" rows="3">{{ $rack->keterangan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top bg-light py-2">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
@endforeach
@endsection


