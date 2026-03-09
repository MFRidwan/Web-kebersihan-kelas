<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengumumanController extends Controller
{
    /**
     * Display a listing of pengumuman with search.
     */
    public function index(Request $request)
    {
        $query = Pengumuman::with('kelas');

        // 🔍 SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                  ->orWhere('konten', 'LIKE', "%{$search}%");
            });
        }

        // 🔍 FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔍 FILTER TAHUN
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $pengumuman = $query->orderBy('created_at', 'desc')
                            ->paginate(10)
                            ->withQueryString();

        $tahunList = Pengumuman::distinct()->pluck('tahun');

        return view('pengumuman.index', compact('pengumuman', 'tahunList'));
    }

    /**
     * Generate otomatis pengumuman kelas terbersih.
     */
    public function generateOtomatis()
    {
        // Ambil kelas dengan rata-rata skor tertinggi minggu ini
        $kelasTerbaik = Kelas::with(['penilaians' => function($query) {
            $query->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()]);
        }])->get()->map(function($kelas) {
            $kelas->rata_rata = $kelas->penilaians->avg('total_skor') ?? 0;
            return $kelas;
        })->sortByDesc('rata_rata')->first();

        if (!$kelasTerbaik || $kelasTerbaik->rata_rata == 0) {
            return redirect()->back()->with('error', 'Belum ada penilaian untuk minggu ini.');
        }

        DB::beginTransaction();

        try {
            Pengumuman::updateOrCreate(
                [
                    'minggu_ke' => now()->weekOfYear,
                    'tahun' => now()->year
                ],
                [
                    'kelas_id' => $kelasTerbaik->id,
                    'judul' => 'Kelas Terbersih Pekan Ini',
                    'konten' => "Selamat kepada Kelas {$kelasTerbaik->nama_kelas} {$kelasTerbaik->jurusan} yang berhasil meraih predikat kelas terbersih pada pekan ke-" . now()->weekOfYear . " dengan skor rata-rata " . number_format($kelasTerbaik->rata_rata, 2),
                    'tanggal_mulai' => now()->startOfWeek(),
                    'tanggal_selesai' => now()->endOfWeek(),
                    'status' => 'aktif'
                ]
            );

            DB::commit();

            return redirect()->route('pengumuman.index')
                           ->with('success', 'Pengumuman kelas terbersih berhasil digenerate.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal generate pengumuman: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified pengumuman.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        try {
            $pengumuman->delete();

            return redirect()->route('pengumuman.index')
                           ->with('success', 'Pengumuman berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus pengumuman.');
        }
    }
}
