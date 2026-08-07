@extends('layouts.app')

@section('title', 'Edit Anggota - TBM Bale Aksara')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-user-pen me-2"></i>Edit Anggota</h4>
        <p class="text-secondary mb-0">Ubah data keanggotaan Taman Baca Masyarakat: {{ $member->nama }}</p>
    </div>
    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $member->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $member->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $member->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $member->tempat_lahir) }}" placeholder="Masukkan tempat lahir">
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $member->tanggal_lahir) }}">
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $member->email) }}" placeholder="Masukkan alamat email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="kelas" class="form-label">Kelas (Opsional)</label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas" value="{{ old('kelas', $member->kelas) }}" placeholder="Masukkan kelas jika ada">
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nomor_hp" class="form-label">Nomor WhatsApp / HP</label>
                            <input type="text" class="form-control @error('nomor_hp') is-invalid @enderror" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp', $member->nomor_hp) }}" required>
                            @error('nomor_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label">Status Anggota</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="Aktif" {{ old('status', $member->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ old('status', $member->status) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="foto" class="form-label">Ubah Foto Profil</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*" onchange="previewImage(this)">
                            <small class="text-secondary fs-8 mt-1 d-block">Biarkan kosong jika tidak ingin mengubah foto profil.</small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat Rumah</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $member->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('members.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-3 px-4">Update Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Image Preview Card -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
            <h6 class="fw-bold mb-3 text-dark">Pratinjau Foto</h6>
            <div class="d-flex justify-content-center mb-3">
                <div class="rounded-circle shadow-sm d-flex align-items-center justify-content-center overflow-hidden" id="preview-container" style="width: 150px; height: 150px; border: {{ $member->foto ? 'none' : '2px dashed #cbd5e1' }};">
                    <i class="fa-solid fa-camera fs-2 opacity-50 {{ $member->foto ? 'd-none' : '' }}" id="preview-icon"></i>
                    <img id="preview-img" src="{{ $member->foto ? asset($member->foto) : '' }}" class="{{ $member->foto ? '' : 'd-none' }} w-100 h-100" style="object-fit: cover;">
                </div>
            </div>
            <p class="text-secondary small mb-0">Foto profil terdaftar anggota perpustakaan.</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const container = document.getElementById('preview-container');
        const img = document.getElementById('preview-img');
        const icon = document.getElementById('preview-icon');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                img.src = e.target.result;
                img.classList.remove('d-none');
                icon.classList.add('d-none');
                container.style.border = 'none';
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            // Restore original photo if exists
            const originalPhoto = "{{ $member->foto ? asset($member->foto) : '' }}";
            if (originalPhoto) {
                img.src = originalPhoto;
                img.classList.remove('d-none');
                icon.classList.add('d-none');
                container.style.border = 'none';
            } else {
                img.src = '';
                img.classList.add('d-none');
                icon.classList.remove('d-none');
                container.style.border = '2px dashed #cbd5e1';
            }
        }
    }
</script>
@endsection
