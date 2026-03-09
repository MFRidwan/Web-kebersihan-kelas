@extends('layouts.app')

@section('title', 'Tambah Kriteria - SIPEKEL')
@section('page-title', 'Tambah Kriteria Penilaian')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>
                    Form Tambah Kriteria
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kriteria.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" class="form-control @error('nama_kriteria') is-invalid @enderror"
                               value="{{ old('nama_kriteria') }}" placeholder="Contoh: Kebersihan Lantai" required>
                        @error('nama_kriteria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="2" placeholder="Penjelasan kriteria">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bobot (%) <span class="text-danger">*</span></label>
                        <input type="number" name="bobot" class="form-control @error('bobot') is-invalid @enderror"
                               value="{{ old('bobot') }}" min="1" max="100" required>
                        <small class="text-muted">Total bobot semua kriteria harus 100%</small>
                        @error('bobot')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe Kriteria <span class="text-danger">*</span></label>
                        <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                            <option value="">Pilih Tipe</option>
                            <option value="kebersihan" {{ old('tipe') == 'lantai' ? 'selected' : '' }}>Keberishan</option>
                            <option value="keindahan" {{ old('tipe') == 'meja' ? 'selected' : '' }}>Keindahan</option>
                            <option value="keteriban" {{ old('tipe') == 'jendela' ? 'selected' : '' }}>Ketertiban</option>
                            <option value="keamanan" {{ old('tipe') == 'papan_tulis' ? 'selected' : '' }}>Keamanan</option>
                            <option value="kekeluargaan" {{ old('tipe') == 'lemari' ? 'selected' : '' }}>Kekeluargaan</option>
                        </select>
                        @error('tipe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kriteria.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Kriteria
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
