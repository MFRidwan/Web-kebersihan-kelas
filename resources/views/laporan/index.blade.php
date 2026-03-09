@extends('layouts.app')

@section('title', 'Laporan Penilaian - SIPEKEL')
@section('page-title', 'Laporan Penilaian Kebersihan')

@section('content')
<div class="row animate-fade-in">
    <div class="col-12">
        <!-- Statistik Cards untuk Guru -->
        @if(auth()->user()->role == 'guru' && auth()->user()->kelas_id)
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Penilaian Kelas Anda</h6>
                        <h3>{{ $statistik['total_penilaian'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Rata-rata Skor</h6>
                        <h3>{{ number_format($statistik['rata_rata_skor'], 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Skor Tertinggi</h6>
                        <h3>{{ number_format($statistik['skor_tertinggi'], 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Skor Terendah</h6>
                        <h3>{{ number_format($statistik['skor_terendah'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Filter Card -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-filter me-2 text-primary"></i>
                    Filter Laporan
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control"
                            value="{{ request('tanggal_mulai') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control"
                            value="{{ request('tanggal_selesai') }}">
                    </div>

                    @if(auth()->user()->role == 'admin')
                    <div class="col-md-2">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} {{ $k->jurusan }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <!-- Untuk guru, tampilkan info kelas -->
                    <div class="col-md-2">
                        <label class="form-label">Kelas Anda</label>
                        <input type="text" class="form-control"
                            value="{{ $kelas->first()->nama_kelas ?? '' }} {{ $kelas->first()->jurusan ?? '' }}"
                            readonly disabled>
                    </div>
                    @endif

                    <div class="col-md-2">
                        <label class="form-label">Penilai</label>
                        <input type="text" name="penilai" class="form-control" placeholder="Nama penilai"
                            value="{{ request('penilai') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai
                            </option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                            <a href="{{ route('laporan.export-pdf', request()->query()) }}" class="btn btn-danger"
                                target="_blank">
                                <i class="fas fa-file-pdf me-1"></i> Export PDF
                            </a>
                            <a href="{{ route('laporan.ranking') }}" class="btn btn-warning">
                                <i class="fas fa-trophy me-1"></i> Lihat Ranking
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Data -->
        <div class="mb-3">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Menampilkan {{ $laporans->firstItem() ?? 0 }} - {{ $laporans->lastItem() ?? 0 }}
                dari {{ $laporans->total() }} data penilaian
                @if(auth()->user()->role == 'guru' && auth()->user()->kelas_id)
                untuk kelas Anda
                @endif
            </small>
        </div>

        <!-- Table Laporan -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-table me-2 text-primary"></i>
                    Data Penilaian
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'tanggal', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}"
                                        class="text-dark text-decoration-none">
                                        Tanggal
                                        @if(request('sort_by') == 'tanggal')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Penilai</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'total_skor', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}"
                                        class="text-dark text-decoration-none">
                                        Total Skor
                                        @if(request('sort_by') == 'total_skor')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporans as $index => $laporan)
                            <tr @if(auth()->user()->role == 'guru' && auth()->user()->kelas_id == $laporan->kelas_id)
                                class="table-primary" @endif>
                                <td>{{ $laporans->firstItem() + $index }}</td>
                                <td>{{ $laporan->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $laporan->kelas->nama_kelas }}</td>
                                <td>{{ $laporan->kelas->jurusan }}</td>
                                <td>{{ $laporan->penilai->name ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $laporan->total_skor >= 85 ? 'success' : ($laporan->total_skor >= 70 ? 'warning' : 'danger') }} fs-6">
                                        {{ number_format($laporan->total_skor, 2) }}
                                    </span>
                                </td>
                                <td>
                                    @if($laporan->total_skor >= 85)
                                    <span class="badge bg-success">Sangat Baik</span>
                                    @elseif($laporan->total_skor >= 70)
                                    <span class="badge bg-warning text-dark">Baik</span>
                                    @elseif($laporan->total_skor >= 50)
                                    <span class="badge bg-info">Cukup</span>
                                    @else
                                    <span class="badge bg-danger">Kurang</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('penilai.penilaian.show', $laporan->id) }}"
                                        class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        @if(request()->query())
                                        Tidak ditemukan data dengan filter yang dipilih
                                        @else
                                        Belum ada data penilaian
                                        @endif
                                    </p>
                                    @if(auth()->user()->role == 'penilai' && !request()->query())
                                    <a href="{{ route('penilai.penilaian.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle"></i> Input Penilaian
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Halaman {{ $laporans->currentPage() }} dari {{ $laporans->lastPage() }}
                        </small>
                    </div>
                    <div>
                        {{ $laporans->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
