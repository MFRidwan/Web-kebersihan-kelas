@extends('layouts.app')

@section('title', 'Dashboard Admin - SIPEKEL')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row animate-fade-in">
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Kelas</h6>
                        <h2 class="mb-0">{{ $totalKelas }}</h2>
                    </div>
                    <i class="fas fa-building fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Penilai</h6>
                        <h2 class="mb-0">{{ $totalPenilai }}</h2>
                    </div>
                    <i class="fas fa-user-check fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Guru</h6>
                        <h2 class="mb-0">{{ $totalGuru }}</h2>
                    </div>
                    <i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Penilaian Minggu Ini</h6>
                        <h2 class="mb-0">{{ $penilaianMingguIni }}</h2>
                    </div>
                    <i class="fas fa-clipboard-check fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row animate-fade-in">
    <!-- Grafik Kebersihan -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2 text-primary"></i>
                    Grafik Kebersihan 30 Hari Terakhir
                </h5>
            </div>
            <div class="card-body">
                <canvas id="cleanlinessChart" height="300"></canvas>
                @if($grafikData->isEmpty())
                    <p class="text-center text-muted my-4">Belum ada data penilaian</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Ranking Kelas -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy me-2 text-warning"></i>
                    🏆 Ranking Kelas Terbaik
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Kelas</th>
                                <th>Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankingKelas as $index => $kelas)
                            <tr>
                                <td>
                                    @if($index == 0)
                                        <span class="badge-ranking badge-gold">🥇</span>
                                    @elseif($index == 1)
                                        <span class="badge-ranking badge-silver">🥈</span>
                                    @elseif($index == 2)
                                        <span class="badge-ranking badge-bronze">🥉</span>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td>{{ $kelas->nama_kelas }} {{ $kelas->jurusan }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">{{ number_format($kelas->total_skor, 2) }}</span>
                                        <div class="progress flex-grow-1" style="height: 5px;">
                                            <div class="progress-bar bg-success" style="width: {{ $kelas->total_skor }}%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('laporan.ranking') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">
                    <i class="fas fa-chart-simple me-1"></i> Lihat Ranking Lengkap
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row animate-fade-in">
    <!-- Statistik Tambahan -->
    <div class="col-md-3 mb-4">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h6>Total Kriteria</h6>
                <h3>{{ $totalKriteria }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <h6>Total Penilaian</h6>
                <h3>{{ $totalPenilaian }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2 text-primary"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Tambah Kelas
                    </a>
                    <a href="{{ route('admin.kriteria.create') }}" class="btn btn-success">
                        <i class="fas fa-plus-circle"></i> Tambah Kriteria
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-info text-white">
                        <i class="fas fa-user-plus"></i> Tambah User
                    </a>
                    <a href="{{ route('laporan.export-pdf') }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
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
    const ctx = document.getElementById('cleanlinessChart').getContext('2d');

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
                label: 'Rata-rata Skor Kebersihan',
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
