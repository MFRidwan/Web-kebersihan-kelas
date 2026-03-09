@extends('layouts.app')

@section('title', 'Input Penilaian - SIPEKEL')
@section('page-title', 'Form Penilaian Kebersihan Kelas')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard-check me-2 text-primary"></i>
                    Input Nilai Kebersihan Kelas
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Berikan nilai <strong>0 - 100</strong> untuk setiap kriteria penilaian.
                </div>

                <form action="{{ route('penilai.penilaian.store') }}" method="POST" enctype="multipart/form-data" id="penilaianForm">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="kelas_id" class="form-label fw-bold">
                                    <i class="fas fa-school me-1 text-primary"></i>
                                    Pilih Kelas <span class="text-danger">*</span>
                                </label>
                                <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }} {{ $k->jurusan }} (Wali: {{ $k->wali_kelas ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="foto_bukti" class="form-label fw-bold">
                                    <i class="fas fa-camera me-1 text-primary"></i>
                                    Upload Foto Bukti
                                </label>
                                <input type="file" name="foto_bukti" id="foto_bukti"
                                       class="form-control @error('foto_bukti') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg">
                                <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                                @error('foto_bukti')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Kriteria Penilaian</th>
                                    <th width="15%">Bobot</th>
                                    <th width="20%">Nilai (0-100)</th>
                                    <th width="30%">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kriterias as $index => $kriteria)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $kriteria->nama_kriteria }}</strong>
                                    </td>
                                    <td>{{ $kriteria->bobot }}%</td>
                                    <td>
                                        <input type="number"
                                               name="kriteria_{{ $kriteria->id }}"
                                               id="kriteria_{{ $kriteria->id }}"
                                               class="form-control nilai-input"
                                               min="0"
                                               max="100"
                                               value="{{ old('kriteria_' . $kriteria->id, 0) }}"
                                               required>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $kriteria->deskripsi ?? '-' }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total Skor:</th>
                                    <th>
                                        <span id="totalSkor" class="text-primary fs-5">0.00</span>
                                    </th>
                                    <th>
                                        <span id="kategoriSkor" class="badge bg-secondary">Belum lengkap</span>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="form-group mb-4">
                        <label for="catatan" class="form-label fw-bold">
                            <i class="fas fa-pencil-alt me-1 text-primary"></i>
                            Catatan (Opsional)
                        </label>
                        <textarea name="catatan" id="catatan" rows="3"
                                  class="form-control @error('catatan') is-invalid @enderror"
                                  placeholder="Contoh: Lantai sedikit basah, jendela perlu dibersihkan...">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('penilai.penilaian.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i> Simpan Penilaian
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
document.addEventListener('DOMContentLoaded', function() {
    // ✅ Data bobot dari server - PAKAI $kriterias (dengan 's')
    const bobot = {
        @foreach($kriterias as $kriteria)
            {{ $kriteria->id }}: {{ $kriteria->bobot }},
        @endforeach
    };

    const nilaiInputs = document.querySelectorAll('.nilai-input');
    const totalSkorSpan = document.getElementById('totalSkor');
    const kategoriSkorSpan = document.getElementById('kategoriSkor');

    function hitungTotalSkor() {
        let total = 0;

        nilaiInputs.forEach(input => {
            let id = input.name.replace('kriteria_', '');
            let nilai = parseFloat(input.value) || 0;
            total += (nilai * (bobot[id] || 0) / 100);
        });

        totalSkorSpan.textContent = total.toFixed(2);

        // Tentukan kategori
        if (total >= 85) {
            kategoriSkorSpan.textContent = 'Sangat Baik';
            kategoriSkorSpan.className = 'badge bg-success';
        } else if (total >= 70) {
            kategoriSkorSpan.textContent = 'Baik';
            kategoriSkorSpan.className = 'badge bg-warning text-dark';
        } else if (total >= 50) {
            kategoriSkorSpan.textContent = 'Cukup';
            kategoriSkorSpan.className = 'badge bg-info';
        } else {
            kategoriSkorSpan.textContent = 'Kurang';
            kategoriSkorSpan.className = 'badge bg-danger';
        }
    }

    // Event listener untuk setiap input
    nilaiInputs.forEach(input => {
        input.addEventListener('input', hitungTotalSkor);
    });

    // Hitung awal
    hitungTotalSkor();

    // Validasi foto
    const fotoInput = document.getElementById('foto_bukti');
    if (fotoInput) {
        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar',
                    text: 'Ukuran file maksimal 2MB'
                });
                this.value = '';
            }
        });
    }

    // Validasi form submit
    const form = document.getElementById('penilaianForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            let valid = true;
            nilaiInputs.forEach(input => {
                let nilai = parseInt(input.value);
                if (isNaN(nilai) || nilai < 0 || nilai > 100) {
                    valid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!valid) {
                Swal.fire({
                    icon: 'error',
                    title: 'Nilai Tidak Valid',
                    text: 'Semua nilai harus diisi antara 0 - 100'
                });
                return;
            }

            Swal.fire({
                title: 'Simpan Penilaian?',
                html: `Total skor: <strong>${totalSkorSpan.textContent}</strong><br>Kategori: <strong>${kategoriSkorSpan.textContent}</strong>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    }
});
</script>
@endpush

