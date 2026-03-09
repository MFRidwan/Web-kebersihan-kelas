<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penilaian Kebersihan Kelas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        h1 {
            text-align: center;
            color: #1E3A5F;
            margin-bottom: 5px;
        }
        h3 {
            text-align: center;
            color: #666;
            margin-top: 0;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #1E3A5F;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: black;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <h1>SIPEKEL - SMKN 1 Maja</h1>
    <h3>Laporan Penilaian Kebersihan Kelas</h3>

    <p><strong>Periode:</strong>
        @if(request('tanggal_mulai'))
            {{ date('d/m/Y', strtotime(request('tanggal_mulai'))) }} -
            {{ date('d/m/Y', strtotime(request('tanggal_selesai') ?? now())) }}
        @else
            Semua Waktu
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Penilai</th>
                <th>Total Skor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $index => $laporan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($laporan->tanggal)) }}</td>
                <td>{{ $laporan->kelas->nama_kelas }}</td>
                <td>{{ $laporan->kelas->jurusan }}</td>
                <td>{{ $laporan->penilai->name ?? '-' }}</td>
                <td>
                    <strong>{{ number_format($laporan->total_skor, 2) }}</strong>
                </td>
                <td>
                    @if($laporan->total_skor >= 85)
                        <span style="background: #28a745; color: white; padding: 3px 8px; border-radius: 4px;">Sangat Baik</span>
                    @elseif($laporan->total_skor >= 70)
                        <span style="background: #ffc107; color: black; padding: 3px 8px; border-radius: 4px;">Baik</span>
                    @else
                        <span style="background: #dc3545; color: white; padding: 3px 8px; border-radius: 4px;">Perlu Perbaikan</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}<br>
        Sistem Informasi Penilaian Kebersihan Kelas (SIPEKEL)<br>
        SMKN 1 Maja
    </div>
</body>
</html>
