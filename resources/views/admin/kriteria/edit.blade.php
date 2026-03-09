@extends('layouts.app')

@section('title', 'Edit Kriteria - SIPEKEL')
@section('page-title', 'Edit Kriteria Penilaian')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2 text-primary"></i>
                    Form Edit Kriteria: {{ $kriteria->nama_kriteria }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kriteria.update', $kriteria->id) }}" method="POST" id="editForm">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" class="form-control @error('nama_kriteria') is-invalid @enderror"
                               value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" required>
                        @error('nama_kriteria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="3">{{ old('deskripsi', $kriteria->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bobot (%) <span class="text-danger">*</span></label>
                        <input type="number" name="bobot" class="form-control @error('bobot') is-invalid @enderror"
                               value="{{ old('bobot', $kriteria->bobot) }}" min="1" max="100" required>
                        <small class="text-muted">Total bobot semua kriteria harus 100%</small>
                        @error('bobot')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe Kriteria <span class="text-danger">*</span></label>
                        <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                            <option value="">Pilih Tipe</option>
                            <option value="kebersihan" {{ old('tipe', $kriteria->tipe) == 'lantai' ? 'selected' : '' }}>Kebersihan</option>
                            <option value="keindahan" {{ old('tipe', $kriteria->tipe) == 'meja' ? 'selected' : '' }}>Keindahan</option>
                            <option value="ketertiban" {{ old('tipe', $kriteria->tipe) == 'jendela' ? 'selected' : '' }}>Ketertiban</option>
                            <option value="keamanan" {{ old('tipe', $kriteria->tipe) == 'papan_tulis' ? 'selected' : '' }}>Keamanan</option>
                            <option value="kekeluargaan" {{ old('tipe', $kriteria->tipe) == 'lemari' ? 'selected' : '' }}>Kekeluargaan</option>
                        </select>
                        @error('tipe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kriteria.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Update Kriteria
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
        text: 'Apakah Anda yakin ingin mengubah kriteria ini?',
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
