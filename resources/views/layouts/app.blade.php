<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="{{ session('theme', 'light') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPEKEL - SMKN 1 Maja')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    :root {
        --navy: #1E3A5F;
        --navy-light: #2E4A6F;
        --navy-dark: #0A1E2F;
        --white: #FFFFFF;
        --green: #28A745;
        --green-light: #D4EDDA;
        --gray-light: #F8F9FA;
        --gray: #6C757D;
        --gray-dark: #343A40;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--gray-light);
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    /* Dark Mode */
    [data-bs-theme="dark"] {
        --bs-body-bg: #1a1d20;
        --bs-body-color: #e9ecef;
    }

    [data-bs-theme="dark"] body {
        background-color: #1a1d20;
        color: #e9ecef;
    }

    [data-bs-theme="dark"] .card {
        background-color: #2c3034;
        border-color: #444;
    }

    [data-bs-theme="dark"] .card-header,
    [data-bs-theme="dark"] .card-footer {
        background-color: #2c3034;
        border-color: #444;
        color: #e9ecef;
    }

    [data-bs-theme="dark"] .table {
        color: #e9ecef;
    }

    [data-bs-theme="dark"] .table td,
    [data-bs-theme="dark"] .table th {
        border-color: #444;
    }

    [data-bs-theme="dark"] .bg-white {
        background-color: #2c3034 !important;
    }

    [data-bs-theme="dark"] .text-dark {
        color: #e9ecef !important;
    }

    [data-bs-theme="dark"] .btn-outline-secondary {
        color: #e9ecef;
        border-color: #666;
    }

    /* Sidebar */
    .sidebar {
        background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
        min-height: 100vh;
        transition: all 0.3s;
    }

    [data-bs-theme="dark"] .sidebar {
        background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 100%);
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.8);
        padding: 0.8rem 1.5rem;
        margin: 0.2rem 1rem;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .sidebar .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
        transform: translateX(5px);
    }

    .sidebar .nav-link.active {
        background: var(--green);
        color: var(--white);
    }

    [data-bs-theme="dark"] .sidebar .nav-link.active {
        background: #198754;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    .badge-ranking {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .badge-gold {
        background: gold;
        color: #000;
    }

    .badge-silver {
        background: silver;
        color: #000;
    }

    .badge-bronze {
        background: #cd7f32;
        color: #fff;
    }

    .animate-fade-in {
        animation: fadeIn 0.5s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            min-height: auto;
        }
    }
    </style>

    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            @auth
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white mb-0">SIPEKEL</h4>
                        <small class="text-white-50">SMKN 1 Maja</small>
                        <hr class="bg-white opacity-25">
                        <div class="mt-3">
                            <span
                                class="badge bg-{{ auth()->user()->role == 'admin' ? 'danger' : (auth()->user()->role == 'penilai' ? 'warning' : 'info') }} text-white">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </div>
                    </div>

                    <!-- Sidebar Navigation -->
                    <ul class="nav flex-column">
                        @php
                        $role = auth()->user()->role;
                        $currentRoute = request()->route() ? request()->route()->getName() : '';
                        @endphp

                        @if($role == 'admin')
                        <!-- Admin Menu -->
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'admin.kelas') ? 'active' : '' }}"
                                href="{{ route('admin.kelas.index') }}">
                                <i class="fas fa-building me-2"></i> Data Kelas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'admin.kriteria') ? 'active' : '' }}"
                                href="{{ route('admin.kriteria.index') }}">
                                <i class="fas fa-list-check me-2"></i> Data Kriteria
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'admin.users') ? 'active' : '' }}"
                                href="{{ route('admin.users.index') }}">
                                <i class="fas fa-users me-2"></i> Kelola User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'laporan') ? 'active' : '' }}"
                                href="{{ route('laporan.index') }}">
                                <i class="fas fa-file-alt me-2"></i> Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'pengumuman') ? 'active' : '' }}"
                                href="{{ route('pengumuman.index') }}">
                                <i class="fas fa-bullhorn me-2"></i> Pengumuman
                            </a>
                        </li>
                        @endif

                        @if($role == 'penilai')
                        <!-- Penilai Menu -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('penilai.dashboard') ? 'active' : '' }}"
                                href="{{ route('penilai.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('penilai.penilaian.index') ? 'active' : '' }}"
                                href="{{ route('penilai.penilaian.index') }}">
                                <i class="fas fa-clipboard-list me-2"></i> Riwayat Penilaian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('penilai.penilaian.create') ? 'active' : '' }}"
                                href="{{ route('penilai.penilaian.create') }}">
                                <i class="fas fa-plus-circle me-2 text-success"></i> <strong>Tambah Penilaian</strong>
                            </a>
                        </li>
                        <!-- 🏆 TAMBAHKAN MENU RANKING -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan.ranking') ? 'active' : '' }}"
                                href="{{ route('laporan.ranking') }}">
                                <i class="fas fa-trophy me-2 text-warning"></i> Ranking Kelas
                            </a>
                        </li>
                        @endif

                        @if($role == 'guru')
                        <!-- Guru Menu -->
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'guru.dashboard') ? 'active' : '' }}"
                                href="{{ route('guru.dashboard') }}">
                                <i class="fas fa-chalkboard-teacher me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'laporan.ranking') ? 'active' : '' }}"
                                href="{{ route('laporan.ranking') }}">
                                <i class="fas fa-trophy me-2"></i> Ranking Kelas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'laporan.index') ? 'active' : '' }}"
                                href="{{ route('laporan.index') }}">
                                <i class="fas fa-chart-line me-2"></i> Laporan Penilaian
                            </a>
                        </li>
                        @endif

                        <!-- Menu untuk semua role -->
                        <li class="nav-item mt-3">
                            <hr class="bg-white opacity-25">
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'profile') ? 'active' : '' }}"
                                href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-circle me-2"></i> Profile Saya
                            </a>
                        </li>

                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="button"
                                    class="nav-link text-danger bg-transparent border-0 w-100 text-start"
                                    id="logout-btn">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>

                    <!-- Dark Mode Toggle -->
                    <!-- <div class="position-absolute bottom-0 top-10 start-0 p-3 w-100">
                        <div class="d-flex align-items-center justify-content-between text-white">
                            <span><i class="fas {{ session('theme') == 'dark' ? 'fa-sun' : 'fa-moon' }} me-2"></i>
                                {{ session('theme') == 'dark' ? 'Light Mode' : 'Dark Mode' }}</span>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="darkModeToggle"
                                    {{ session('theme') == 'dark' ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div> -->
                </div>
            </nav>
            @endauth

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @auth
                <!-- Header -->
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2 fw-bold">@yield('page-title')</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user me-2"></i> Profile
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                @endauth

                <!-- Alert Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show animate-fade-in" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show animate-fade-in" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



    <!-- SweetAlert Auto Messages -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const flashData = {
            success: '{{ session('
            success ') }}',
            error: '{{ session('
            error ') }}',
            warning: '{{ session('
            warning ') }}',
            info: '{{ session('
            info ') }}'
        };

        // Cek dan tampilkan SweetAlert
        if (flashData.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: flashData.success,
                timer: 3000,
                showConfirmButton: true,
                confirmButtonColor: '#28a745'
            });
        } else if (flashData.error) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: flashData.error,
                confirmButtonColor: '#dc3545'
            });
        } else if (flashData.warning) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: flashData.warning,
                confirmButtonColor: '#ffc107'
            });
        } else if (flashData.info) {
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: flashData.info,
                confirmButtonColor: '#17a2b8'
            });
        }
    });
    </script>

    <!-- Dark Mode Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const darkModeToggle = document.getElementById('darkModeToggle');

        if (darkModeToggle) {
            darkModeToggle.addEventListener('change', function(e) {
                const isDark = e.target.checked;
                const theme = isDark ? 'dark' : 'light';

                document.documentElement.setAttribute('data-bs-theme', theme);

                fetch('/toggle-theme', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            theme: theme
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        location.reload();
                    });
            });
        }
    });
    </script>

    <!-- Delete Form Confirmation -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete form dengan class 'delete-form'
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });

        // Edit button dengan class 'edit-btn'
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;

                Swal.fire({
                    title: 'Konfirmasi Edit',
                    text: 'Apakah Anda yakin ingin mengedit data ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0d6efd',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Edit!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });

        // Reset password button
        document.querySelectorAll('.reset-password-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                const name = this.dataset.name || 'user ini';

                Swal.fire({
                    title: 'Reset Password',
                    html: `Reset password <strong>${name}</strong> menjadi <code>password123</code>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6c757d',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Reset!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });

        // Toggle status button
        document.querySelectorAll('.toggle-status-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                const action = this.dataset.action || 'mengubah status';
                const name = this.dataset.name || 'user ini';

                Swal.fire({
                    title: 'Konfirmasi',
                    text: `Apakah Anda yakin ingin ${action} ${name}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#ffc107',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });

        // Logout button
        const logoutBtn = document.getElementById('logout-btn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function() {
                Swal.fire({
                    title: 'Logout',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Logout!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            });
        }
    });
    </script>

    @stack('scripts')
</body>

</html>
