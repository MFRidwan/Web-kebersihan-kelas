<?php

namespace App\Http\Controllers\Penilai;

use App\Http\Controllers\Controller;
use App\Models\TransaksiPenilaian;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Statistik Utama
        $totalPenilaian = TransaksiPenilaian::where('user_id', $user->id)->count();
        $rataRataSkor = TransaksiPenilaian::where('user_id', $user->id)->avg('total_skor') ?? 0;
        $skorTertinggi = TransaksiPenilaian::where('user_id', $user->id)->max('total_skor') ?? 0;
        $skorTerendah = TransaksiPenilaian::where('user_id', $user->id)->min('total_skor') ?? 0;

        // Cek penilaian hari ini
        $cekPenilaianHariIni = TransaksiPenilaian::where('user_id', $user->id)
                                                 ->whereDate('tanggal', today())
                                                 ->exists();

        // Grafik 30 Hari Terakhir
        $grafikData = TransaksiPenilaian::select(
            DB::raw('DATE(tanggal) as date'),
            DB::raw('AVG(total_skor) as avg_score')
        )
        ->where('user_id', $user->id)
        ->whereBetween('tanggal', [now()->subDays(30), now()])
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // 🏆 RANKING KELAS TERBAIK (SEMUA KELAS)
        $rankingKelas = Kelas::with(['penilaians' => function($q) {
            $q->latest()->limit(1);
        }])->get()->map(function($kelas) {
            $lastPenilaian = $kelas->penilaians->first();
            $kelas->total_skor = $lastPenilaian ? $lastPenilaian->total_skor : 0;
            $kelas->rata_rata = $kelas->penilaians()->avg('total_skor') ?? 0;
            $kelas->jumlah_penilaian = $kelas->penilaians()->count();
            return $kelas;
        })->sortByDesc('total_skor')->take(5); // Ambil 5 besar

        // 🏆 KELAS YANG PALING SERING DINILAI OLEH PENILAI INI
        $kelasFavorit = TransaksiPenilaian::where('user_id', $user->id)
            ->select('kelas_id', DB::raw('COUNT(*) as total'))
            ->with('kelas')
            ->groupBy('kelas_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        return view('penilai.dashboard', compact(
            'totalPenilaian',
            'rataRataSkor',
            'skorTertinggi',
            'skorTerendah',
            'cekPenilaianHariIni',
            'grafikData',
            'rankingKelas',
            'kelasFavorit'
        ));
    }
}
