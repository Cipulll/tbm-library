@extends('layouts.app')

@section('title', 'Backup & Restore Database - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-database me-2"></i>Backup & Restore Database</h4>
        <p class="text-secondary mb-0">Kelola cadangan basis data SQL perpustakaan sekolah</p>
    </div>
    <form action="{{ route('backup.run') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary rounded-3">
            <i class="fa-solid fa-download-open me-2"></i>Buat Backup SQL Baru
        </button>
    </form>
</div>

<!-- Alert notifications -->
@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-file-invoice text-primary me-2"></i>Daftar File SQL Backup</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Nama File SQL</th>
                        <th>Ukuran File</th>
                        <th>Waktu Pembuatan</th>
                        <th class="pe-4 text-end" style="width: 320px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $index => $bk)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $index + 1 }}</td>
                            <td class="font-mono text-dark fw-bold">{{ $bk['filename'] }}</td>
                            <td class="text-secondary small">{{ $bk['size'] }}</td>
                            <td class="text-secondary small">{{ $bk['created_at'] }}</td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <!-- Restore Form -->
                                    <form action="{{ route('backup.restore') }}" method="POST" class="restore-form">
                                        @csrf
                                        <input type="hidden" name="filename" value="{{ $bk['filename'] }}">
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-restore" title="Restore Database">
                                            <i class="fa-solid fa-arrow-rotate-left me-1"></i>Restore
                                        </button>
                                    </form>

                                    <!-- Download Button -->
                                    <a href="{{ route('backup.download', $bk['filename']) }}" class="btn btn-sm btn-outline-success" title="Download SQL">
                                        <i class="fa-solid fa-download me-1"></i>Unduh
                                    </a>

                                    <!-- Delete Form -->
                                    <form action="{{ route('backup.destroy', $bk['filename']) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus File" data-confirm-text="File backup database ini akan dihapus permanen!">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-folder-open fs-2 mb-2 d-block"></i>
                                Belum ada file backup database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


