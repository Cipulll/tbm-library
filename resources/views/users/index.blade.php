@extends('layouts.app')

@section('title', 'Kelola Petugas - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-user-gear me-2"></i>Kelola Petugas</h4>
        <p class="text-secondary mb-0">Manajemen akun administrator dan petugas sirkulasi perpustakaan</p>
    </div>
    <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fa-solid fa-plus me-2"></i>Tambah Petugas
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
            <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Hak Akses / Role</th>
                        <th>Tanggal Terdaftar</th>
                        <th class="pe-4 text-end" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $usr)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $usr->nama }}</td>
                            <td class="font-mono text-secondary small">{{ $usr->username }}</td>
                            <td>
                                <span class="badge {{ $usr->isAdmin() ? 'bg-primary' : 'bg-secondary' }} px-2.5 py-1.5" style="font-size: 0.75rem;">
                                    <i class="fa-solid {{ $usr->isAdmin() ? 'fa-user-shield' : 'fa-user' }} me-1"></i>
                                    {{ $usr->role->nama ?? 'Petugas' }}
                                </span>
                            </td>
                            <td class="text-secondary small">{{ $usr->created_at->format('d M Y H:i') }}</td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editUserModal{{ $usr->id }}">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    @if($usr->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $usr->id) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-confirm-text="Akun petugas ini akan dihapus permanen!">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-light text-secondary border small py-2 px-2.5">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-users-slash fs-2 mb-2 d-block"></i>
                                Belum ada data petugas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="addUserModalLabel">Tambah Petugas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Ahmad Dhani" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username unik" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" aria-label="Tampilkan password" title="Tampilkan password">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="role_id" class="form-label">Hak Akses / Role</label>
                        <select class="form-select" id="role_id" name="role_id" required>
                            <option value="" disabled selected>Pilih Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Petugas</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Edit Modals (Placed outside the table body loop to maintain valid HTML markup) -->
@foreach($users as $usr)
<!-- Edit User Modal -->
                        <div class="modal fade" id="editUserModal{{ $usr->id }}" data-bs-backdrop="static" tabindex="-1" aria-labelledby="editUserModalLabel{{ $usr->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title fw-bold" id="editUserModalLabel{{ $usr->id }}">Edit Petugas</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('users.update', $usr->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label for="nama{{ $usr->id }}" class="form-label">Nama Lengkap</label>
                                                <input type="text" class="form-control" id="nama{{ $usr->id }}" name="nama" value="{{ $usr->nama }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="username{{ $usr->id }}" class="form-label">Username</label>
                                                <input type="text" class="form-control" id="username{{ $usr->id }}" name="username" value="{{ $usr->username }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="password{{ $usr->id }}" class="form-label">Password <span class="text-secondary small">(Kosongkan jika tidak ingin diubah)</span></label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control" id="password{{ $usr->id }}" name="password" placeholder="Masukkan password baru">
                                                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password{{ $usr->id }}" aria-label="Tampilkan password" title="Tampilkan password">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="role_id{{ $usr->id }}" class="form-label">Hak Akses / Role</label>
                                                <select class="form-select" id="role_id{{ $usr->id }}" name="role_id" required>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->id }}" {{ $usr->role_id == $role->id ? 'selected' : '' }}>{{ $role->nama }}</option>
                                                    @endforeach
                                                </select>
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

@section('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const passwordInput = document.getElementById(button.dataset.target);
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            button.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            button.querySelector('i').className = isHidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        });
    });
</script>
@endsection


