<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use App\Models\TransaksiPenilaian;
use App\Models\KriteriaPenilaian;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama
        $totalKelas = Kelas::count();
        $totalPenilai = User::where('role', 'penilai')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalKriteria = KriteriaPenilaian::count();
        $totalPenilaian = TransaksiPenilaian::count();

        // Penilaian Minggu Ini
        $penilaianMingguIni = TransaksiPenilaian::whereBetween('tanggal', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->count();

        // Grafik 30 Hari Terakhir
        $grafikData = TransaksiPenilaian::select(
            DB::raw('DATE(tanggal) as date'),
            DB::raw('AVG(total_skor) as avg_score')
        )
        ->whereBetween('tanggal', [now()->subDays(30), now()])
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Ranking Kelas Terbaik
        $rankingKelas = Kelas::with(['penilaians' => function($q) {
            $q->latest()->limit(1);
        }])->get()->map(function($kelas) {
            $lastPenilaian = $kelas->penilaians->first();
            $kelas->total_skor = $lastPenilaian ? $lastPenilaian->total_skor : 0;
            $kelas->rata_rata = $kelas->penilaians()->avg('total_skor') ?? 0;
            return $kelas;
        })->sortByDesc('total_skor')->take(5);

        return view('admin.dashboard', compact(
            'totalKelas',
            'totalPenilai',
            'totalGuru',
            'totalKriteria',
            'totalPenilaian',
            'penilaianMingguIni',
            'grafikData',
            'rankingKelas'
        ));
    }
}
