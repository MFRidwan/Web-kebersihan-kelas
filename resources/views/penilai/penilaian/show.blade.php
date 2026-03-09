@extends('layouts.app')

@section('title', 'Detail Penilaian - SIPEKEL')
@section('page-title', 'Detail Penilaian Kelas')

@section('content')
<div class="row animate-fade-in">
    <div class="col-md-8 mx-auto">
        <!-- Info Card -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    Informasi Penilaian
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Tanggal Penilaian</th>
                        <td>: {{ $penilaian->tanggal->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>: {{ $penilaian->kelas->nama_kelas }} {{ $penilaian->kelas->jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Wali Kelas</th>
                        <td>: {{ $penilaian->kelas->wali_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Penilai</th>
                        <td>: {{ $penilaian->penilai->name }}</td>
                    </tr>
                    <tr>
                        <th>Total Skor</th>
                        <td>:
                            <span class="badge bg-{{ $penilaian->total_skor >= 85 ? 'success' : ($penilaian->total_skor >= 70 ? 'warning' : 'danger') }} fs-6">
                                {{ number_format($penilaian->total_skor, 2) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>:
                            @if($penilaian->total_skor >= 85)
                                <span class="badge bg-success">Sangat Baik</span>
                            @elseif($penilaian->total_skor >= 70)
                                <span class="badge bg-warning text-dark">Baik</span>
                            @elseif($penilaian->total_skor >= 50)
                                <span class="badge bg-info">Cukup</span>
                            @else
                                <span class="badge bg-danger">Kurang</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>: {{ $penilaian->catatan ?? '-' }}</td>
                    </tr>
                </table>

                @if($penilaian->foto_bukti)
                <div class="mt-3 text-center">
                    <h6>Foto Bukti:</h6>
                    <img src="{{ asset('storage/' . $penilaian->foto_bukti) }}"
                         class="img-fluid rounded" style="max-height: 300px;" alt="Foto Bukti">
                </div>
                @endif
            </div>
        </div>

        <!-- Detail Nilai Card -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list-check me-2 text-primary"></i>
                    Detail Nilai Per Kriteria
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kriteria</th>
                            <th>Bobot</th>
                            <th>Nilai</th>
                            <th>Skor Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penilaian->details as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->kriteria->nama_kriteria }}</td>
                            <td>{{ $detail->kriteria->bobot }}%</td>
                            <td>{{ $detail->nilai }}</td>
                            <td>
                                <strong>{{ number_format($detail->skor_akhir, 2) }}</strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end">Total Skor:</th>
                            <th>{{ number_format($penilaian->total_skor, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('penilai.penilaian.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat
            </a>
            <div>
                @if($penilaian->tanggal->format('Y-m-d') == now()->format('Y-m-d'))
                    <a href="{{ route('penilai.penilaian.edit', $penilaian->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                @endif
                <a href="{{ route('penilai.penilaian.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-1"></i> Input Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
