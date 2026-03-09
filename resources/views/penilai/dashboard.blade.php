@extends('layouts.app')

@section('title', 'Dashboard Penilai - SIPEKEL')
@section('page-title', 'Dashboard Penilai')

@section('content')
<div class="row animate-fade-in">
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Penilaian</h6>
                        <h2 class="mb-0">{{ $totalPenilaian }}</h2>
                        <small>Kali menilai</small>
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
        <div class="card bg-{{ $cekPenilaianHariIni ? 'warning' : 'secondary' }} text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Status Hari Ini</h6>
                        @if($cekPenilaianHariIni)
                            <h4 class="mb-0">✅ Sudah Menilai</h4>
                            <small>{{ now()->format('d/m/Y') }}</small>
                        @else
                            <h4 class="mb-0">⏰ Belum Menilai</h4>
                            <a href="{{ route('penilai.penilaian.create') }}" class="btn btn-light btn-sm mt-2">
                                <i class="fas fa-plus-circle"></i> Nilai Sekarang
                            </a>
                        @endif
                    </div>
                    <i class="fas fa-calendar-check fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row animate-fade-in">
    <!-- Grafik Perkembangan -->
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-area me-2 text-primary"></i>
                    Grafik Perkembangan Penilaian (30 Hari Terakhir)
                </h5>
            </div>
            <div class="card-body">
                <canvas id="penilaianChart" height="300"></canvas>
                @if($grafikData->isEmpty())
                    <p class="text-center text-muted my-4">Belum ada data penilaian</p>
                @endif
            </div>
        </div>
    </div>

    <!-- 🏆 RANKING KELAS TERBAIK -->
    <div class="col-md-5 mb-4">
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
                                        @if($kelas->jumlah_penilaian > 0)
                                            <small class="text-muted">({{ $kelas->jumlah_penilaian }}x)</small>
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
</div>

<div class="row animate-fade-in">
    <!-- Kelas Favorit -->
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-star me-2 text-warning"></i>
                    Kelas Paling Sering Anda Nilai
                </h5>
            </div>
            <div class="card-body">
                @if($kelasFavorit->isNotEmpty())
                    @foreach($kelasFavorit as $kelas)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>{{ $kelas->kelas->nama_kelas }} {{ $kelas->kelas->jurusan }}</span>
                                <span class="badge bg-primary">{{ $kelas->total }}x</span>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-info" style="width: {{ ($kelas->total / $kelasFavorit->max('total')) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-3">Belum ada data penilaian</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2 text-warning"></i>
                    Menu Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <a href="{{ route('penilai.penilaian.create') }}" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <br>Input Penilaian
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="{{ route('penilai.penilaian.index') }}" class="btn btn-info text-white w-100 py-3">
                            <i class="fas fa-history fa-2x mb-2"></i>
                            <br>Riwayat Penilaian
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="{{ route('laporan.ranking') }}" class="btn btn-success w-100 py-3">
                            <i class="fas fa-trophy fa-2x mb-2"></i>
                            <br>Lihat Ranking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('penilaianChart').getContext('2d');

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
                label: 'Rata-rata Skor',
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
@endpush
