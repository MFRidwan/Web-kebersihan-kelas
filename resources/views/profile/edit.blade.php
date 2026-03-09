@extends('layouts.app')

@section('title', 'Profile Saya - SIPEKEL')
@section('page-title', 'Profile Saya')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-id-card me-2 text-primary"></i>
                    Informasi Akun
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="avatar-circle mx-auto mb-3" style="width: 100px; height: 100px; background: #1E3A5F; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 40px; color: white; font-weight: bold;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>
                    <h4>{{ auth()->user()->name }}</h4>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                    <span class="badge bg-{{ auth()->user()->role == 'admin' ? 'danger' : (auth()->user()->role == 'penilai' ? 'warning' : 'info') }} fs-6">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

                <hr>

                <div class="text-start">
                    <p><i class="fas fa-id-card me-2 text-primary"></i> <strong>NIP:</strong> {{ auth()->user()->nip ?? '-' }}</p>
                    <p><i class="fas fa-calendar me-2 text-primary"></i> <strong>Bergabung:</strong> {{ auth()->user()->created_at->format('d F Y') }}</p>
                    <p><i class="fas fa-check-circle me-2 text-success"></i> <strong>Status:</strong>
                        @if(auth()->user()->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </p>
                    @if(auth()->user()->kelas)
                        <p><i class="fas fa-school me-2 text-primary"></i> <strong>Kelas Wali:</strong> {{ auth()->user()->kelas->nama_kelas }} {{ auth()->user()->kelas->jurusan }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-edit me-2 text-primary"></i>
                    Edit Profile
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" id="updateProfileBtn">
                        <i class="fas fa-save me-1"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-lock me-2 text-warning"></i>
                    Ganti Password
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}" id="passwordForm">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                               name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control"
                               name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-warning" id="updatePasswordBtn">
                        <i class="fas fa-key me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>

        @if(auth()->user()->role != 'admin')
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Hapus Akun
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Setelah akun dihapus, semua data akan hilang permanen.</p>
                <button type="button" class="btn btn-danger" id="deleteAccountBtn">
                    <i class="fas fa-trash-alt me-1"></i> Hapus Akun
                </button>

                <form id="deleteAccountForm" method="POST" action="{{ route('profile.destroy') }}" class="d-none">
                    @csrf
                    @method('delete')
                    <input type="password" name="password" id="delete_password" required>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Update profile confirmation
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Konfirmasi Update',
            text: 'Apakah Anda yakin ingin mengupdate profile?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Update!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    // Update password confirmation
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Konfirmasi Ganti Password',
            text: 'Apakah Anda yakin ingin mengganti password?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Ganti!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    // Delete account
    const deleteBtn = document.getElementById('deleteAccountBtn');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Akun',
                text: 'Apakah Anda yakin ingin menghapus akun ini? Tindakan ini tidak dapat dibatalkan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                input: 'password',
                inputLabel: 'Masukkan password untuk konfirmasi',
                inputPlaceholder: 'Password Anda',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                preConfirm: (password) => {
                    document.getElementById('delete_password').value = password;
                    document.getElementById('deleteAccountForm').submit();
                }
            });
        });
    }
</script>
@endpush
