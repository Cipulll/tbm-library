@extends('layouts.app')

@section('title', 'Log Aktivitas - TBM Bale Aksara')

@section('page_title', 'Log Aktivitas')
@section('page_subtitle', 'Riwayat log pencatatan aksi operasional petugas perpustakaan')

@section('page_actions')
    @if($logs->count() > 0)
        <form action="{{ route('logs.clear') }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm rounded-3 btn-delete" data-confirm-text="Apakah Anda yakin ingin menghapus seluruh riwayat log aktivitas? Tindakan ini tidak dapat dibatalkan!">
                <i class="fa-solid fa-trash-can me-1"></i> Bersihkan Log
            </button>
        </form>
    @endif
@endsection

@section('content')

<!-- Search Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('logs.index') }}" method="GET" class="row g-3">
            <div class="col-12 col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-white text-secondary border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari petugas, role, jenis aktivitas, atau keterangan..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <a href="{{ route('logs.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrows-rotate me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th style="width: 180px;">Waktu Kejadian</th>
                        <th>Petugas</th>
                        <th style="width: 140px;">Role / Hak Akses</th>
                        <th style="width: 180px;">Jenis Aktivitas</th>
                        <th>Keterangan / Deskripsi</th>
                        <th class="pe-4 text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                        <tr>
                            <td class="ps-4 text-secondary fw-semibold">{{ $logs->firstItem() + $index }}</td>
                            <td class="text-secondary small font-mono">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td><strong class="text-dark">{{ $log->username }}</strong></td>
                            <td>
                                <span class="badge {{ $log->role === 'Administrator' ? 'bg-primary' : 'bg-secondary' }} px-2.5 py-1.5" style="font-size: 0.72rem;">
                                    {{ $log->role }}
                                </span>
                            </td>
                            <td><span class="fw-semibold text-primary small">{{ $log->aktivitas }}</span></td>
                            <td class="text-secondary small" style="line-height: 1.5;">{{ $log->deskripsi ?? '-' }}</td>
                            <td class="pe-4 text-end">
                                <form action="{{ route('logs.destroy', $log->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-outline-danger btn-delete" title="Hapus Baris Log">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-clipboard-list fs-2 mb-2 d-block"></i>
                                Belum ada log aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($logs->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
