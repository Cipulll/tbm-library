@extends('layouts.app')

@section('title', 'Daftar Anggota - TBM Bale Aksara')

@section('page_title', 'Daftar Anggota')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Daftar Anggota</li>
@endsection

@section('page_actions')
    <button class="btn btn-outline-success d-flex align-items-center gap-2 fs-7" data-bs-toggle="modal" data-bs-target="#importExcelModal">
        <i class="fa-solid fa-file-excel"></i> Import Excel
    </button>
    <a href="{{ route('members.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm fs-7">
        <i class="fa-solid fa-plus"></i> Tambah Anggota
    </a>
@endsection

@section('content')

<!-- Filter & Search Section -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('members.index') }}" method="GET" class="row g-3 ajax-search-form">
            <div class="col-12 col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-secondary"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, nomor anggota, kelas, nomor hp..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrows-rotate me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Members Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Foto</th>
                        <th>Nomor Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Nomor HP</th>
                        <th>Status</th>
                        <th class="pe-4 text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $index => $member)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $members->firstItem() + $index }}</td>
                            <td>
                                @if($member->foto)
                                    <img src="{{ asset($member->foto) }}" alt="Foto" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-light text-secondary rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-user fs-6 opacity-75"></i>
                                    </div>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border font-mono fs-7.5">{{ $member->nomor_anggota }}</span></td>
                            <td class="fw-semibold text-dark">{{ $member->nama }}</td>
                            <td class="text-secondary small">{{ $member->jenis_kelamin }}</td>
                            <td class="text-dark fw-medium small">{{ $member->kelas }}</td>
                            <td class="text-secondary small">{{ $member->nomor_hp }}</td>
                            <td>
                                <span class="badge {{ $member->status === 'Aktif' ? 'bg-success-light text-success' : 'bg-danger-light text-danger' }} border px-2 py-1 fs-8">
                                    {{ $member->status }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-1.5">
                                    <a href="{{ route('members.show', $member->id) }}" class="btn btn-sm btn-outline-info" title="Detail Kartu">
                                        <i class="fa-solid fa-id-card"></i>
                                    </a>
                                    <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Anggota">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus Anggota" data-confirm-text="Data anggota ini akan dihapus permanen dari sistem!">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-users-slash fs-2 mb-2 d-block"></i>
                                Tidak ditemukan data anggota.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($members->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Import Excel Modal -->
<div class="modal fade" id="importExcelModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="importExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="importExcelModalLabel">Import Data Anggota via Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('import.members') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="text-secondary small mb-3">Unggah file spreadsheet (.xlsx, .xls, .csv) dengan struktur kolom: <strong>nama, jenis_kelamin, kelas, nomor_hp, alamat</strong>.</p>
                    <div class="mb-3">
                        <label for="file_excel" class="form-label fw-bold">Pilih File Excel</label>
                        <input class="form-control" type="file" id="file_excel" name="file_excel" accept=".xlsx, .xls, .csv" required>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success text-white btn-sm px-3 fw-bold">Unggah & Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@endsection
