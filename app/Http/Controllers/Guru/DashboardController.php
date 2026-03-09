<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\TransaksiPenilaian;
use App\Models\Pengumuman;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Cek apakah guru memiliki kelas
        if (!$user->kelas_id) {
            return view('guru.dashboard', [
                'hasKelas' => false,
                'message' => 'Anda belum memiliki kelas wali. Silakan hubungi admin.',
                'penilaians' => collect([]),
                'grafikData' => collect([]),
                'totalPenilaian' => 0,
                'rataRataSkor' => 0,
                'skorTerakhir' => null,
                'skorTertinggi' => 0,
                'skorTerendah' => 0,
                'pengumuman' => Pengumuman::with('kelas')
                                         ->where('status', 'aktif')
                                         ->whereDate('tanggal_mulai', '<=', now())
                                         ->whereDate('tanggal_selesai', '>=', now())
                                         ->orderBy('created_at', 'desc')
                                         ->get(),
                'rankingKelas' => collect([])
            ]);
        }

        // Data penilaian kelas wali
        $penilaians = TransaksiPenilaian::with('penilai')
                                        ->where('kelas_id', $user->kelas_id)
                                        ->orderBy('tanggal', 'desc')
                                        ->limit(10)
                                        ->get();

        // Grafik perkembangan 30 hari terakhir
        $grafikData = TransaksiPenilaian::select(
            DB::raw('DATE(tanggal) as date'),
            DB::raw('AVG(total_skor) as avg_score')
        )
        ->where('kelas_id', $user->kelas_id)
        ->whereBetween('tanggal', [now()->subDays(30), now()])
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Statistik
        $totalPenilaian = TransaksiPenilaian::where('kelas_id', $user->kelas_id)->count();
        $rataRataSkor = TransaksiPenilaian::where('kelas_id', $user->kelas_id)->avg('total_skor') ?? 0;
        $skorTerakhir = TransaksiPenilaian::where('kelas_id', $user->kelas_id)
                                         ->orderBy('tanggal', 'desc')
                                         ->first();
        $skorTertinggi = TransaksiPenilaian::where('kelas_id', $user->kelas_id)->max('total_skor') ?? 0;
        $skorTerendah = TransaksiPenilaian::where('kelas_id', $user->kelas_id)->min('total_skor') ?? 0;

        // Pengumuman kelas terbersih
        $pengumuman = Pengumuman::with('kelas')
                                ->where('status', 'aktif')
                                ->whereDate('tanggal_mulai', '<=', now())
                                ->whereDate('tanggal_selesai', '>=', now())
                                ->orderBy('created_at', 'desc')
                                ->get();

        // 🏆 Ranking kelas (untuk perbandingan)
        $rankingKelas = Kelas::with(['penilaians' => function($q) {
            $q->latest()->limit(1);
        }])->get()->map(function($kelas) {
            $lastPenilaian = $kelas->penilaians->first();
            $kelas->total_skor = $lastPenilaian ? $lastPenilaian->total_skor : 0;
            return $kelas;
        })->sortByDesc('total_skor')->take(5);

        return view('guru.dashboard', [
            'penilaians' => $penilaians,
            'grafikData' => $grafikData,
            'totalPenilaian' => $totalPenilaian,
            'rataRataSkor' => $rataRataSkor,
            'skorTerakhir' => $skorTerakhir,
            'skorTertinggi' => $skorTertinggi,
            'skorTerendah' => $skorTerendah,
            'pengumuman' => $pengumuman,
            'rankingKelas' => $rankingKelas,
            'hasKelas' => true,
            'message' => null
        ]);
    }
}
