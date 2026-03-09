@extends('layouts.app')

@section('title', 'Edit Penilaian - SIPEKEL')
@section('page-title', 'Edit Penilaian Kelas')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2 text-warning"></i>
                    Edit Penilaian - {{ $penilaian->kelas->nama_kelas }} {{ $penilaian->kelas->jurusan }}
                    ({{ $penilaian->tanggal->format('d/m/Y') }})
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Anda hanya dapat mengedit penilaian pada hari yang sama. Saat ini: {{ now()->format('d/m/Y') }}
                </div>

                <form action="{{ route('penilai.penilaian.update', $penilaian->id) }}" method="POST" id="editForm">
                    @csrf
                    @method('PUT')

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Kriteria Penilaian</th>
                                    <th width="15%">Bobot</th>
                                    <th width="20%">Nilai (0-100)</th>
                                    <th width="30%">Nilai Sebelumnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kriterias as $index => $kriteria)
                                @php
                                    $detail = $details[$kriteria->id] ?? null;
                                    $nilaiLama = $detail ? $detail->nilai : 0;
                                @endphp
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
                                               value="{{ old('kriteria_' . $kriteria->id, $nilaiLama) }}"
                                               required>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $nilaiLama }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total Skor:</th>
                                    <th>
                                        <span id="totalSkor" class="text-primary fs-5">{{ number_format($penilaian->total_skor, 2) }}</span>
                                    </th>
                                    <th>
                                        <span id="kategoriSkor" class="badge bg-{{ $penilaian->total_skor >= 85 ? 'success' : ($penilaian->total_skor >= 70 ? 'warning' : 'danger') }}">
                                            @if($penilaian->total_skor >= 85)
                                                Sangat Baik
                                            @elseif($penilaian->total_skor >= 70)
                                                Baik
                                            @elseif($penilaian->total_skor >= 50)
                                                Cukup
                                            @else
                                                Kurang
                                            @endif
                                        </span>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="form-group mb-4">
                        <label for="catatan" class="form-label fw-bold">Catatan</label>
                        <textarea name="catatan" id="catatan" rows="3"
                                  class="form-control">{{ old('catatan', $penilaian->catatan) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('penilai.penilaian.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning" id="submitBtn">
                            <i class="fas fa-save me-1"></i> Update Penilaian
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
    $(document).ready(function() {
        // Hitung total skor otomatis
        function hitungTotalSkor() {
            let total = 0;
            let bobot = {
                @foreach($kriterias as $kriteria)
                    {{ $kriteria->id }}: {{ $kriteria->bobot }},
                @endforeach
            };

            $('.nilai-input').each(function() {
                let id = $(this).attr('name').replace('kriteria_', '');
                let nilai = parseFloat($(this).val()) || 0;
                total += (nilai * bobot[id] / 100);
            });

            $('#totalSkor').text(total.toFixed(2));

            // Tentukan kategori
            if (total >= 85) {
                $('#kategoriSkor').text('Sangat Baik').removeClass().addClass('badge bg-success');
            } else if (total >= 70) {
                $('#kategoriSkor').text('Baik').removeClass().addClass('badge bg-warning text-dark');
            } else if (total >= 50) {
                $('#kategoriSkor').text('Cukup').removeClass().addClass('badge bg-info');
            } else {
                $('#kategoriSkor').text('Kurang').removeClass().addClass('badge bg-danger');
            }
        }

        $('.nilai-input').on('input', hitungTotalSkor);

        // Konfirmasi submit
        $('#editForm').submit(function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Update Penilaian?',
                html: `Total skor baru: <strong>${$('#totalSkor').text()}</strong>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Update!',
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
