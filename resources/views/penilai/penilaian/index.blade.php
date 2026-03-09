@extends('layouts.app')

@section('title', 'Penilaian Saya - SIPEKEL')
@section('page-title', 'Riwayat Penilaian Saya')

@section('content')
<div class="row animate-fade-in">
    <div class="col-12">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6 class="card-title">Total Penilaian</h6>
                        <h3 class="mb-0">{{ $totalPenilaian }}</h3>
                        <small>Kali menilai</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6 class="card-title">Rata-rata Skor</h6>
                        <h3 class="mb-0">{{ number_format($rataRataSkor, 2) }}</h3>
                        <small>Dari semua penilaian</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6 class="card-title">Skor Tertinggi</h6>
                        <h3 class="mb-0">{{ number_format($skorTertinggi, 2) }}</h3>
                        <small>Penilaian terbaik</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-{{ $cekPenilaianHariIni ? 'warning' : 'secondary' }} text-white">
                    <div class="card-body">
                        <h6 class="card-title">Status Hari Ini</h6>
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
                </div>
            </div>
        </div>

        <!-- Alert jika belum menilai hari ini -->
        @if(!$cekPenilaianHariIni)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Anda belum melakukan penilaian hari ini!</strong>
                Silakan input penilaian untuk kelas yang tersedia.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2 text-primary"></i>
                    Riwayat Penilaian
                </h5>
                <a href="{{ route('penilai.penilaian.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i> Input Penilaian Baru
                </a>
            </div>
            <div class="card-body">
                <!-- 🔍 FILTER LENGKAP -->
                <div class="accordion mb-4" id="filterAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ request()->anyFilled(['tanggal', 'kelas_id', 'jurusan', 'bulan', 'tahun', 'skor_min', 'skor_max', 'status']) ? '' : 'collapsed' }}"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                                <i class="fas fa-filter me-2 text-primary"></i>
                                Filter Pencarian {{ request()->anyFilled(['tanggal', 'kelas_id', 'jurusan', 'bulan', 'tahun', 'skor_min', 'skor_max', 'status']) ? '(Aktif)' : '' }}
                            </button>
                        </h2>
                        <div id="filterCollapse" class="accordion-collapse collapse {{ request()->anyFilled(['tanggal', 'kelas_id', 'jurusan', 'bulan', 'tahun', 'skor_min', 'skor_max', 'status']) ? 'show' : '' }}">
                            <div class="accordion-body">
                                <form action="{{ route('penilai.penilaian.index') }}" method="GET" class="row g-3">
                                    <!-- Baris 1: Filter Dasar -->
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Kelas</label>
                                        <select name="kelas_id" class="form-select">
                                            <option value="">Semua Kelas</option>
                                            @foreach($kelasList as $k)
                                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                                    {{ $k->nama_kelas }} {{ $k->jurusan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Jurusan</label>
                                        <select name="jurusan" class="form-select">
                                            <option value="">Semua Jurusan</option>
                                            @foreach($jurusanList as $j)
                                                <option value="{{ $j }}" {{ request('jurusan') == $j ? 'selected' : '' }}>
                                                    {{ $j }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="">Semua</option>
                                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        </select>
                                    </div>

                                    <!-- Baris 2: Filter Bulan/Tahun -->
                                    <div class="col-md-3">
                                        <label class="form-label">Bulan</label>
                                        <select name="bulan" class="form-select">
                                            <option value="">Semua Bulan</option>
                                            @foreach($bulanList as $key => $bulan)
                                                <option value="{{ $key }}" {{ request('bulan') == $key ? 'selected' : '' }}>
                                                    {{ $bulan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tahun</label>
                                        <select name="tahun" class="form-select">
                                            <option value="">Semua Tahun</option>
                                            @foreach($tahunList as $t)
                                                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>
                                                    {{ $t }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Baris 3: Filter Skor -->
                                    <div class="col-md-3">
                                        <label class="form-label">Skor Minimal</label>
                                        <input type="number" name="skor_min" class="form-control"
                                               value="{{ request('skor_min') }}" min="0" max="100" step="0.01">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Skor Maksimal</label>
                                        <input type="number" name="skor_max" class="form-control"
                                               value="{{ request('skor_max') }}" min="0" max="100" step="0.01">
                                    </div>

                                    <!-- Baris 4: Range Tanggal -->
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal Mulai</label>
                                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal Selesai</label>
                                        <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                                    </div>

                                    <!-- Baris 5: Tombol Aksi -->
                                    <div class="col-12">
                                        <hr>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search me-1"></i> Terapkan Filter
                                            </button>
                                            <a href="{{ route('penilai.penilaian.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-redo me-1"></i> Reset Filter
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Data -->
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Menampilkan {{ $penilaians->firstItem() ?? 0 }} - {{ $penilaians->lastItem() ?? 0 }}
                        dari {{ $penilaians->total() }} data penilaian
                        @if(request('tanggal'))
                            pada tanggal {{ \Carbon\Carbon::parse(request('tanggal'))->format('d/m/Y') }}
                        @endif
                    </small>
                </div>

                <!-- Table Penilaian -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'tanggal', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-dark text-decoration-none">
                                        Tanggal
                                        @if(request('sort_by') == 'tanggal')
                                            <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'total_skor', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-dark text-decoration-none">
                                        Total Skor
                                        @if(request('sort_by') == 'total_skor')
                                            <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Kategori</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penilaians as $index => $p)
                            <tr>
                                <td>{{ $loop->iteration + ($penilaians->currentPage() - 1) * $penilaians->perPage() }}</td>
                                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                                <td><strong>{{ $p->kelas->nama_kelas }}</strong></td>
                                <td>{{ $p->kelas->jurusan }}</td>
                                <td>{{ $p->kelas->wali_kelas ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $p->total_skor >= 85 ? 'success' : ($p->total_skor >= 70 ? 'warning' : 'danger') }} fs-6">
                                        {{ number_format($p->total_skor, 2) }}
                                    </span>
                                </td>
                                <td>
                                    @if($p->total_skor >= 85)
                                        <span class="badge bg-success">Sangat Baik</span>
                                    @elseif($p->total_skor >= 70)
                                        <span class="badge bg-warning text-dark">Baik</span>
                                    @elseif($p->total_skor >= 50)
                                        <span class="badge bg-info">Cukup</span>
                                    @else
                                        <span class="badge bg-danger">Kurang</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->foto_bukti)
                                        <a href="{{ asset('storage/' . $p->foto_bukti) }}" target="_blank" class="btn btn-sm btn-info">
                                            <i class="fas fa-image"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('penilai.penilaian.show', $p->id) }}"
                                           class="btn btn-sm btn-info text-white" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if($p->tanggal->format('Y-m-d') == now()->format('Y-m-d'))
                                            <a href="{{ route('penilai.penilaian.edit', $p->id) }}"
                                               class="btn btn-sm btn-warning text-white" title="Edit (Hari ini)">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif

                                        <form action="{{ route('penilai.penilaian.destroy', $p->id) }}"
                                              method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        @if(request()->anyFilled(['tanggal', 'kelas_id', 'jurusan', 'bulan', 'tahun', 'skor_min', 'skor_max']))
                                            Tidak ditemukan data dengan filter yang dipilih
                                        @else
                                            Belum ada data penilaian
                                        @endif
                                    </p>
                                    <a href="{{ route('penilai.penilaian.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle"></i> Input Penilaian
                                    </a>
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
                            Halaman {{ $penilaians->currentPage() }} dari {{ $penilaians->lastPage() }}
                        </small>
                    </div>
                    <div>
                        {{ $penilaians->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Hapus Penilaian?',
                text: "Data penilaian yang dihapus tidak dapat dikembalikan!",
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
</script>
@endpush
