@extends('layouts.app')

@section('title', 'Edit Kelas - SIPEKEL')
@section('page-title', 'Edit Kelas: ' . $kelas->nama_kelas . ' ' . $kelas->jurusan)

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2 text-primary"></i>
                    Form Edit Kelas
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST" id="editForm">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                        <select name="nama_kelas" class="form-select @error('nama_kelas') is-invalid @enderror" required>
                            <option value="">Pilih Kelas</option>
                            <option value="X" {{ old('nama_kelas', $kelas->nama_kelas) == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                            <option value="XI" {{ old('nama_kelas', $kelas->nama_kelas) == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                            <option value="XII" {{ old('nama_kelas', $kelas->nama_kelas) == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                        </select>
                        @error('nama_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
                               value="{{ old('jurusan', $kelas->jurusan) }}" placeholder="Contoh: RPL 1, TKJ 2, MM 3" required>
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Wali Kelas</label>
                        <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($guruTersedia as $guru)
                                <option value="{{ $guru->id }}" {{ $kelas->wali_kelas == $guru->name ? 'selected' : '' }}>
                                    {{ $guru->name }} ({{ $guru->nip ?? '-' }})
                                    @if($guru->kelas_id && $guru->kelas_id != $kelas->id)
                                        - Saat ini wali kelas: {{ $guru->kelas->nama_kelas ?? 'Unknown' }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Atau isi manual di bawah</small>
                        @error('guru_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Wali Kelas (Manual)</label>
                        <input type="text" name="wali_kelas" class="form-control @error('wali_kelas') is-invalid @enderror"
                               value="{{ old('wali_kelas', $kelas->wali_kelas) }}" placeholder="Nama lengkap wali kelas">
                        @error('wali_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Siswa</label>
                        <input type="number" name="total_siswa" class="form-control @error('total_siswa') is-invalid @enderror"
                               value="{{ old('total_siswa', $kelas->total_siswa ?? 0) }}" min="0" max="100">
                        @error('total_siswa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Update Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Konfirmasi Update',
        text: 'Apakah Anda yakin ingin mengubah data kelas ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Update!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>
@endpush
