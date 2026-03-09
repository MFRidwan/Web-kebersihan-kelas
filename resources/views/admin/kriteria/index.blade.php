@extends('layouts.app')

@section('title', 'Kriteria Penilaian - SIPEKEL')
@section('page-title', 'Kriteria Penilaian')

@section('content')
<div class="row animate-fade-in">
    <div class="col-12">
        <!-- Info Total Bobot -->
        <div class="alert {{ $totalBobot == 100 ? 'alert-success' : 'alert-warning' }} mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas {{ $totalBobot == 100 ? 'fa-check-circle' : 'fa-exclamation-triangle' }} me-2"></i>
                    <strong>Total Bobot:</strong> {{ $totalBobot }}% dari 100%
                </div>
                @if($totalBobot != 100)
                <span class="badge bg-danger">Kurang {{ $sisaBobot }}%</span>
                @else
                <span class="badge bg-success">Bobot sudah 100% ✓</span>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list-check me-2 text-primary"></i>
                    Daftar Kriteria Penilaian
                </h5>
                <a href="{{ route('admin.kriteria.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Kriteria
                </a>
            </div>
            <div class="card-body">
                <!-- 🔍 FORM SEARCH & FILTER LENGKAP -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <form action="{{ route('admin.kriteria.index') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search text-primary"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-start-0"
                                        placeholder="Cari nama kriteria atau deskripsi..."
                                        value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <select name="tipe" class="form-select">
                                    <option value="">Semua Tipe</option>
                                    <option value="lantai" {{ request('tipe') == 'lantai' ? 'selected' : '' }}>Lantai
                                    </option>
                                    <option value="meja" {{ request('tipe') == 'meja' ? 'selected' : '' }}>Meja & Kursi
                                    </option>
                                    <option value="jendela" {{ request('tipe') == 'jendela' ? 'selected' : '' }}>Jendela
                                    </option>
                                    <option value="papan_tulis"
                                        {{ request('tipe') == 'papan_tulis' ? 'selected' : '' }}>Papan Tulis</option>
                                    <option value="lemari" {{ request('tipe') == 'lemari' ? 'selected' : '' }}>Lemari &
                                        Rak</option>
                                    <option value="kebersihan_umum"
                                        {{ request('tipe') == 'kebersihan_umum' ? 'selected' : '' }}>Kebersihan Umum
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">Min</span>
                                    <input type="number" name="bobot_min" class="form-control" placeholder="Bobot Min"
                                        value="{{ request('bobot_min') }}" min="1" max="100">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">Max</span>
                                    <input type="number" name="bobot_max" class="form-control" placeholder="Bobot Max"
                                        value="{{ request('bobot_max') }}" min="1" max="100">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Data -->
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Menampilkan {{ $kriterias->firstItem() ?? 0 }} - {{ $kriterias->lastItem() ?? 0 }}
                        dari {{ $kriterias->total() }} data kriteria
                        @if(request('search'))
                        dengan kata kunci "{{ request('search') }}"
                        @endif
                    </small>
                </div>

                <!-- Table Kriteria -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'nama_kriteria', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}"
                                        class="text-dark text-decoration-none">
                                        Nama Kriteria
                                        @if(request('sort_by') == 'nama_kriteria')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Deskripsi</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'bobot', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}"
                                        class="text-dark text-decoration-none">
                                        Bobot
                                        @if(request('sort_by') == 'bobot')
                                        <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Tipe</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kriterias as $index => $k)
                            <tr>
                                <td>{{ $loop->iteration + ($kriterias->currentPage() - 1) * $kriterias->perPage() }}
                                </td>
                                <td><strong>{{ $k->nama_kriteria }}</strong></td>
                                <td>{{ $k->deskripsi ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $k->bobot }}%</span></td>
                                <td>
                                    @switch($k->tipe)
                                    @case('lantai') <span class="badge bg-info">Lantai</span> @break
                                    @case('meja') <span class="badge bg-success">Meja & Kursi</span> @break
                                    @case('jendela') <span class="badge bg-warning">Jendela</span> @break
                                    @case('papan_tulis') <span class="badge bg-danger">Papan Tulis</span> @break
                                    @case('lemari') <span class="badge bg-secondary">Lemari & Rak</span> @break
                                    @default <span class="badge bg-dark">Kebersihan Umum</span>
                                    @endswitch
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.kriteria.edit', $k->id) }}"
                                            class="btn btn-sm btn-info text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.kriteria.destroy', $k->id) }}" method="POST"
                                            class="d-inline delete-form">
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
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-list-check fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        @if(request('search') || request('tipe') || request('bobot_min'))
                                        Tidak ditemukan kriteria dengan filter yang dipilih
                                        @else
                                        Belum ada data kriteria
                                        @endif
                                    </p>
                                    <a href="{{ route('admin.kriteria.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle"></i> Tambah Kriteria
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
                            Halaman {{ $kriterias->currentPage() }} dari {{ $kriterias->lastPage() }}
                        </small>
                    </div>
                    <div>
                        {{ $kriterias->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
            title: 'Hapus Kriteria?',
            text: "Data kriteria yang dihapus tidak dapat dikembalikan!",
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
