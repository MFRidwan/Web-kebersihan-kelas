@extends('layouts.app')

@section('title', 'Ranking Kelas - SIPEKEL')
@section('page-title', '🏆 Ranking Kelas Terbersih')

@section('content')
<div class="row animate-fade-in">
    <div class="col-12">
        <!-- Search Card -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-search me-2 text-primary"></i>
                    Cari Kelas
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.ranking') }}" method="GET" class="row g-3">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-primary"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0"
                                   placeholder="Cari nama kelas atau jurusan..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="jurusan" class="form-select">
                            <option value="">Semua Jurusan</option>
                            @foreach($jurusanList as $j)
                                <option value="{{ $j }}" {{ request('jurusan') == $j ? 'selected' : '' }}>
                                    {{ $j }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="tingkat" class="form-select">
                            <option value="">Semua Tingkat</option>
                            @foreach($tingkatList as $t)
                                <option value="{{ $t }}" {{ request('tingkat') == $t ? 'selected' : '' }}>
                                    Kelas {{ $t }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy me-2 text-warning"></i>
                    Peringkat Kebersihan Kelas
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="10%">Peringkat</th>
                                <th width="25%">Kelas</th>
                                <th width="25%">Jurusan</th>
                                <th width="20%">Wali Kelas</th>
                                <th width="20%">Skor Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- ✅ PERBAIKAN: GANTI $ranking MENJADI $kelas --}}
                            @forelse($kelas as $index => $k)
                            <tr class="{{ $index < 3 ? 'table-warning' : '' }} {{ isset($k->is_kelas_saya) && $k->is_kelas_saya ? 'table-primary' : '' }}">
                                <td>
                                    @if($index == 0)
                                        <span class="badge-ranking badge-gold">🥇</span> 1
                                    @elseif($index == 1)
                                        <span class="badge-ranking badge-silver">🥈</span> 2
                                    @elseif($index == 2)
                                        <span class="badge-ranking badge-bronze">🥉</span> 3
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $k->nama_kelas }}</strong></td>
                                <td>{{ $k->jurusan }}</td>
                                <td>{{ $k->wali_kelas ?? '-' }}</td>
                                <td>
                                    @if($k->total_skor > 0)
                                        <span class="badge bg-{{ $k->total_skor >= 85 ? 'success' : ($k->total_skor >= 70 ? 'warning' : 'danger') }} fs-6">
                                            {{ number_format($k->total_skor, 2) }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $k->tanggal_penilaian ? $k->tanggal_penilaian->format('d/m/Y') : '-' }}</small>
                                    @else
                                        <span class="badge bg-secondary">Belum dinilai</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-trophy fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        @if(request('search') || request('jurusan') || request('tingkat'))
                                            Tidak ditemukan kelas dengan filter yang dipilih
                                        @else
                                            Belum ada data kelas
                                        @endif
                                    </p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-4">
                    <a href="{{ route('laporan.export-pdf', ['ranking' => true] + request()->query()) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-1"></i> Export PDF
                    </a>
                    <a href="{{ route('laporan.export-excel') }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
