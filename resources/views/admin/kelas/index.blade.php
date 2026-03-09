@extends('layouts.app')

@section('title', 'Data Kelas - SIPEKEL')
@section('page-title', 'Data Kelas')

@section('content')
<div class="row animate-fade-in">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-building me-2 text-primary"></i>
                    Daftar Kelas
                </h5>
                <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Kelas
                </a>
            </div>
            <div class="card-body">
                <!-- 🔍 FORM SEARCH & FILTER LENGKAP -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <form action="{{ route('admin.kelas.index') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search text-primary"></i>
                                    </span>
                                    <input type="text"
                                           name="search"
                                           class="form-control border-start-0"
                                           placeholder="Cari kelas, jurusan, atau wali kelas..."
                                           value="{{ request('search') }}">
                                </div>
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
                                <select name="status_wali" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="ada" {{ request('status_wali') == 'ada' ? 'selected' : '' }}>Ada Wali Kelas</option>
                                    <option value="tidak_ada" {{ request('status_wali') == 'tidak_ada' ? 'selected' : '' }}>Belum Ada Wali</option>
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

                <!-- Info Data -->
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Menampilkan {{ $kelas->firstItem() ?? 0 }} - {{ $kelas->lastItem() ?? 0 }}
                        dari {{ $kelas->total() }} data kelas
                        @if(request('search'))
                            dengan kata kunci "{{ request('search') }}"
                        @endif
                    </small>
                </div>

                <!-- Table Kelas -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th>Total Siswa</th>
                                <th>Jml Penilaian</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelas as $index => $k)
                            <tr>
                                <td>{{ $loop->iteration + ($kelas->currentPage() - 1) * $kelas->perPage() }}</td>
                                <td><strong>{{ $k->nama_kelas }}</strong></td>
                                <td>{{ $k->jurusan }}</td>
                                <td>
                                    {{ $k->wali_kelas ?? '-' }}
                                    @if($k->wali_kelas)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Belum Ada</span>
                                    @endif
                                </td>
                                <td>{{ $k->total_siswa ?? 0 }} Siswa</td>
                                <td><span class="badge bg-info">{{ $k->penilaians_count }}x</span></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.kelas.edit', $k->id) }}" class="btn btn-sm btn-info text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.kelas.assign-wali', $k->id) }}" class="btn btn-sm btn-warning text-white" title="Assign Wali Kelas">
                                            <i class="fas fa-user-tie"></i>
                                        </a>
                                        <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="d-inline delete-form">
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
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-building fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        @if(request('search'))
                                            Tidak ditemukan kelas dengan kata kunci "{{ request('search') }}"
                                        @else
                                            Belum ada data kelas
                                        @endif
                                    </p>
                                    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle"></i> Tambah Kelas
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
                            Halaman {{ $kelas->currentPage() }} dari {{ $kelas->lastPage() }}
                        </small>
                    </div>
                    <div>
                        {{ $kelas->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
        // Delete confirmation
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Hapus Kelas?',
                text: "Data kelas yang dihapus tidak dapat dikembalikan!",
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
