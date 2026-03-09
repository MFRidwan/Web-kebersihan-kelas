@extends('layouts.app')

@section('title', 'Dashboard Guru - SIPEKEL')
@section('page-title', 'Dashboard Guru - ' . auth()->user()->name)

@section('content')
<div class="row animate-fade-in">
    @if(!$hasKelas)
        <div class="col-12">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ $message ?? 'Anda belum memiliki kelas wali. Silakan hubungi admin.' }}
            </div>
        </div>
    @else
        <!-- Statistik Cards -->
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Total Penilaian</h6>
                            <h2 class="mb-0">{{ $totalPenilaian }}</h2>
                            <small>Kali dinilai</small>
                        </div>
                        <i class="fas fa-clipboard-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Rata-rata Skor</h6>
                            <h2 class="mb-0">{{ number_format($rataRataSkor, 2) }}</h2>
                            <small>Dari semua penilaian</small>
                        </div>
                        <i class="fas fa-chart-line fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Skor Tertinggi</h6>
                            <h2 class="mb-0">{{ number_format($skorTertinggi, 2) }}</h2>
                            <small>Penilaian terbaik</small>
                        </div>
                        <i class="fas fa-star fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Skor Terakhir</h6>
                            <h2 class="mb-0">{{ $skorTerakhir ? number_format($skorTerakhir->total_skor, 2) : '0' }}</h2>
                            <small>{{ $skorTerakhir ? $skorTerakhir->tanggal->format('d/m/Y') : 'Belum ada' }}</small>
                        </div>
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Perkembangan & Ranking -->
        <div class="col-md-8 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-area me-2 text-primary"></i>
                        Grafik Perkembangan Kebersihan Kelas (30 Hari Terakhir)
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="kelasChart" height="300"></canvas>
                    @if($grafikData->isEmpty())
                        <p class="text-center text-muted my-4">Belum ada data penilaian</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2 text-warning"></i>
                        🏆 5 Besar Kelas Terbersih
                    </h5>
                </div>
                <div class="card-body">
                    @if($rankingKelas->isNotEmpty())
                        @foreach($rankingKelas as $index => $kelas)
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <div class="me-2" style="width: 30px;">
                                    @if($index == 0)
                                        <span class="badge-ranking badge-gold">🥇</span>
                                    @elseif($index == 1)
                                        <span class="badge-ranking badge-silver">🥈</span>
                                    @elseif($index == 2)
                                        <span class="badge-ranking badge-bronze">🥉</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span>
                                            <strong>{{ $kelas->nama_kelas }} {{ $kelas->jurusan }}</strong>
                                            @if($kelas->id == auth()->user()->kelas_id)
                                                <span class="badge bg-info text-white ms-1">Kelas Anda</span>
                                            @endif
                                        </span>
                                        <span class="fw-bold text-{{ $kelas->total_skor >= 85 ? 'success' : ($kelas->total_skor >= 70 ? 'warning' : 'danger') }}">
                                            {{ number_format($kelas->total_skor, 2) }}
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-{{ $kelas->total_skor >= 85 ? 'success' : ($kelas->total_skor >= 70 ? 'warning' : 'danger') }}"
                                             style="width: {{ $kelas->total_skor }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="text-center mt-3">
                            <a href="{{ route('laporan.ranking') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-chart-simple me-1"></i> Lihat Ranking Lengkap
                            </a>
                        </div>
                    @else
                        <p class="text-muted text-center py-4">
                            <i class="fas fa-info-circle fa-2x mb-2"></i><br>
                            Belum ada data ranking
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pengumuman Kelas Terbersih & Info Kelas -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bullhorn me-2 text-warning"></i>
                        📢 Pengumuman Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($pengumuman as $peng)
                        <div class="alert alert-success mb-3">
                            <h6 class="alert-heading">{{ $peng->judul }}</h6>
                            <p class="mb-0">{{ $peng->konten }}</p>
                            <small class="text-muted">
                                {{ $peng->tanggal_mulai->format('d/m/Y') }} - {{ $peng->tanggal_selesai->format('d/m/Y') }}
                            </small>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <p class="mb-0">Belum ada pengumuman</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Info Kelas -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-school me-2 text-primary"></i>
                        Informasi Kelas Wali
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th>Kelas</th>
                            <td>: <strong>{{ auth()->user()->kelas->nama_kelas }} {{ auth()->user()->kelas->jurusan }}</strong></td>
                        </tr>
                        <tr>
                            <th>Wali Kelas</th>
                            <td>: {{ auth()->user()->kelas->wali_kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Total Siswa</th>
                            <td>: {{ auth()->user()->kelas->total_siswa ?? '0' }} Orang</td>
                        </tr>
                        <tr>
                            <th>Total Penilaian</th>
                            <td>: {{ $totalPenilaian }} Kali</td>
                        </tr>
                        <tr>
                            <th>Rata-rata Skor</th>
                            <td>: <span class="badge bg-{{ $rataRataSkor >= 85 ? 'success' : ($rataRataSkor >= 70 ? 'warning' : 'danger') }}">{{ number_format($rataRataSkor, 2) }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        Menu Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('laporan.index', ['kelas_id' => auth()->user()->kelas_id]) }}" class="btn btn-primary">
                            <i class="fas fa-file-alt me-1"></i> Lihat Laporan Kelas Saya
                        </a>
                        <a href="{{ route('laporan.ranking') }}" class="btn btn-success">
                            <i class="fas fa-trophy me-1"></i> Lihat Ranking Kelas
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-secondary">
                            <i class="fas fa-user-circle me-1"></i> Profile Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Penilaian Terbaru -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Riwayat Penilaian Kelas (10 Terakhir)
                    </h5>
                    <a href="{{ route('laporan.index', ['kelas_id' => auth()->user()->kelas_id]) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-alt me-1"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Penilai</th>
                                    <th>Total Skor</th>
                                    <th>Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penilaians as $penilaian)
                                <tr>
                                    <td>{{ $penilaian->tanggal->format('d/m/Y') }}</td>
                                    <td>{{ $penilaian->penilai->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $penilaian->total_skor >= 85 ? 'success' : ($penilaian->total_skor >= 70 ? 'warning' : 'danger') }} fs-6">
                                            {{ number_format($penilaian->total_skor, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($penilaian->total_skor >= 85)
                                            <span class="badge bg-success">Sangat Baik</span>
                                        @elseif($penilaian->total_skor >= 70)
                                            <span class="badge bg-warning text-dark">Baik</span>
                                        @elseif($penilaian->total_skor >= 50)
                                            <span class="badge bg-info">Cukup</span>
                                        @else
                                            <span class="badge bg-danger">Kurang</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('penilai.penilaian.show', $penilaian->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data penilaian</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
@if($hasKelas && !$grafikData->isEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('kelasChart').getContext('2d');

    const labels = [
        @foreach($grafikData as $data)
            "{{ \Carbon\Carbon::parse($data->date)->format('d/m') }}",
        @endforeach
    ];

    const scores = [
        @foreach($grafikData as $data)
            {{ number_format($data->avg_score, 2) }},
        @endforeach
    ];

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Skor Kebersihan Kelas Anda',
                data: scores,
                borderColor: '#28A745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#28A745',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Skor'
                    }
                }
            }
        }
    });
});
</script>
@endif
@endpush
