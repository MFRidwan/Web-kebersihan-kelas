@extends('layouts.app')

@section('title', 'Tambah Kelas - SIPEKEL')
@section('page-title', 'Tambah Kelas Baru')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>
                    Form Tambah Kelas
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kelas.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                        <select name="nama_kelas" class="form-select @error('nama_kelas') is-invalid @enderror" required>
                            <option value="">Pilih Kelas</option>
                            <option value="X" {{ old('nama_kelas') == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                            <option value="XI" {{ old('nama_kelas') == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                            <option value="XII" {{ old('nama_kelas') == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                        </select>
                        @error('nama_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
                               value="{{ old('jurusan') }}" placeholder="Contoh: RPL 1, TKJ 2, MM 3" required>
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Wali Kelas</label>
                        <input type="text" name="wali_kelas" class="form-control @error('wali_kelas') is-invalid @enderror"
                               value="{{ old('wali_kelas') }}" placeholder="Nama lengkap wali kelas">
                        @error('wali_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Siswa</label>
                        <input type="number" name="total_siswa" class="form-control @error('total_siswa') is-invalid @enderror"
                               value="{{ old('total_siswa', 0) }}" min="0" max="100">
                        @error('total_siswa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
