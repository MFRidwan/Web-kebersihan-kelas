@extends('layouts.app')

@section('title', 'Assign Wali Kelas - SIPEKEL')
@section('page-title', 'Assign Wali Kelas: ' . $kelas->nama_kelas . ' ' . $kelas->jurusan)

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-tie me-2 text-warning"></i>
                    Form Assign Wali Kelas
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kelas.store-wali', $kelas->id) }}" method="POST" id="assignForm">
                    @csrf

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Pilih guru yang akan menjadi wali kelas <strong>{{ $kelas->nama_kelas }} {{ $kelas->jurusan }}</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Guru <span class="text-danger">*</span></label>
                        <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($guruTersedia as $guru)
                                <option value="{{ $guru->id }}" {{ $kelas->wali_kelas == $guru->name ? 'selected' : '' }}>
                                    {{ $guru->name }} ({{ $guru->nip ?? '-' }})
                                    @if($guru->kelas_id) - Saat ini wali kelas: {{ $guru->kelas->nama_kelas ?? 'Unknown' }} @endif
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Wali Kelas (Manual)</label>
                        <input type="text" name="wali_kelas_manual" class="form-control"
                               value="{{ old('wali_kelas_manual', $kelas->wali_kelas) }}"
                               placeholder="Atau isi manual jika guru tidak terdaftar">
                        <small class="text-muted">Isi jika guru tidak ada di daftar pilihan</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning" id="submitBtn">
                            <i class="fas fa-save"></i> Tetapkan Wali Kelas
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
document.getElementById('assignForm').addEventListener('submit', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Konfirmasi',
        text: 'Tetapkan wali kelas ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tetapkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>
@endpush
