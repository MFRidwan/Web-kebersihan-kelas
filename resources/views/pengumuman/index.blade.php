@extends('layouts.app')

@section('title', 'Pengumuman - SIPEKEL')
@section('page-title', 'Pengumuman Kelas Terbersih')

@section('content')
<div class="row animate-fade-in">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bullhorn me-2 text-primary"></i>
                    Pengumuman Kelas Terbersih
                </h5>
                <form action="{{ route('pengumuman.generate') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Generate pengumuman kelas terbersih untuk minggu ini?')">
                        <i class="fas fa-sync-alt me-1"></i> Generate Otomatis
                    </button>
                </form>
            </div>
            <div class="card-body">
                <!-- 🔍 FORM SEARCH -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <form action="{{ route('pengumuman.index') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search text-primary"></i>
                                    </span>
                                    <input type="text"
                                           name="search"
                                           class="form-control border-start-0"
                                           placeholder="Cari judul atau konten pengumuman..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="tahun" class="form-select">
                                    <option value="">Semua Tahun</option>
                                    @foreach($tahunList as $t)
                                        <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary w-100">
                                    <i class="fas fa-redo me-1"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Data -->
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Menampilkan {{ $pengumuman->firstItem() ?? 0 }} - {{ $pengumuman->lastItem() ?? 0 }}
                        dari {{ $pengumuman->total() }} data pengumuman
                    </small>
                </div>

                <!-- Table Pengumuman -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Kelas</th>
                                <th>Periode</th>
                                <th>Minggu/Tahun</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengumuman as $index => $p)
                            <tr>
                                <td>{{ $loop->iteration + ($pengumuman->currentPage() - 1) * $pengumuman->perPage() }}</td>
                                <td><strong>{{ $p->judul }}</strong></td>
                                <td>{{ $p->kelas->nama_kelas }} {{ $p->kelas->jurusan }}</td>
                                <td>
                                    {{ $p->tanggal_mulai->format('d/m/Y') }} - {{ $p->tanggal_selesai->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">Minggu {{ $p->minggu_ke }}/{{ $p->tahun }}</span>
                                </td>
                                <td>
                                    @if($p->status == 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('pengumuman.destroy', $p->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-bullhorn fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">
                                        @if(request('search') || request('status'))
                                            Tidak ditemukan pengumuman dengan filter yang dipilih
                                        @else
                                            Belum ada pengumuman
                                        @endif
                                    </p>
                                    <form action="{{ route('pengumuman.generate') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-sync-alt"></i> Generate Pengumuman
                                        </button>
                                    </form>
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
                            Halaman {{ $pengumuman->currentPage() }} dari {{ $pengumuman->lastPage() }}
                        </small>
                    </div>
                    <div>
                        {{ $pengumuman->appends(request()->query())->links() }}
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
                title: 'Hapus Pengumuman?',
                text: "Data pengumuman yang dihapus tidak dapat dikembalikan!",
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
