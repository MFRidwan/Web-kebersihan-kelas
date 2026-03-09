<?php

namespace App\Exports;

use App\Models\TransaksiPenilaian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPenilaianExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = TransaksiPenilaian::with(['kelas', 'penilai']);

        if ($this->request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $this->request->tanggal_mulai);
        }

        if ($this->request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $this->request->tanggal_selesai);
        }

        if ($this->request->filled('kelas_id')) {
            $query->where('kelas_id', $this->request->kelas_id);
        }

        return $query->orderBy('tanggal', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Kelas',
            'Jurusan',
            'Penilai',
            'Total Skor',
            'Status',
            'Catatan'
        ];
    }

    public function map($penilaian): array
    {
        static $row = 1;

        return [
            $row++,
            $penilaian->tanggal->format('d/m/Y'),
            $penilaian->kelas->nama_kelas,
            $penilaian->kelas->jurusan,
            $penilaian->penilai->name,
            number_format($penilaian->total_skor, 2),
            ucfirst($penilaian->status),
            $penilaian->catatan ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E3A5F']]],
        ];
    }
}
