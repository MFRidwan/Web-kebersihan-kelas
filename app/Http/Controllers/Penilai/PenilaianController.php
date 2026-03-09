<?php

namespace App\Http\Controllers\Penilai;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\KriteriaPenilaian;
use App\Models\TransaksiPenilaian;
use App\Models\DetailPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PenilaianController extends Controller
{
    /**
     * Display a listing of penilaians with search & filter.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = TransaksiPenilaian::with(['kelas', 'penilai'])
                                   ->where('user_id', $user->id);

        // 🔍 SEARCH TANGGAL
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // 🔍 SEARCH KELAS
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // 🔍 SEARCH JURUSAN
        if ($request->filled('jurusan')) {
            $query->whereHas('kelas', function($q) use ($request) {
                $q->where('jurusan', 'LIKE', "%{$request->jurusan}%");
            });
        }

        // 🔍 FILTER RANGE TANGGAL
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        // 🔍 FILTER BULAN/TAHUN
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal', $request->bulan)
                  ->whereYear('tanggal', $request->tahun);
        }

        // 🔍 FILTER SKOR
        if ($request->filled('skor_min')) {
            $query->where('total_skor', '>=', $request->skor_min);
        }

        if ($request->filled('skor_max')) {
            $query->where('total_skor', '<=', $request->skor_max);
        }

        // 🔍 FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔍 SORTING
        $sortField = $request->get('sort_by', 'tanggal');
        $sortOrder = $request->get('sort_order', 'desc');

        if (in_array($sortField, ['tanggal', 'total_skor', 'created_at'])) {
            $query->orderBy($sortField, $sortOrder);
        } else {
            $query->orderBy('tanggal', 'desc');
        }

        $penilaians = $query->paginate(10)->withQueryString();

        // Untuk dropdown filter
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $jurusanList = Kelas::distinct()->pluck('jurusan');
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tahunList = range(now()->year - 2, now()->year + 1);

        // Statistik
        $totalPenilaian = TransaksiPenilaian::where('user_id', $user->id)->count();
        $rataRataSkor = TransaksiPenilaian::where('user_id', $user->id)->avg('total_skor') ?? 0;
        $skorTertinggi = TransaksiPenilaian::where('user_id', $user->id)->max('total_skor') ?? 0;
        $skorTerendah = TransaksiPenilaian::where('user_id', $user->id)->min('total_skor') ?? 0;

        $cekPenilaianHariIni = TransaksiPenilaian::where('user_id', $user->id)
                                                 ->whereDate('tanggal', today())
                                                 ->exists();

        return view('penilai.penilaian.index', compact(
            'penilaians',
            'totalPenilaian',
            'rataRataSkor',
            'skorTertinggi',
            'skorTerendah',
            'cekPenilaianHariIni',
            'kelasList',
            'jurusanList',
            'bulanList',
            'tahunList'
        ));
    }

    /**
     * Show form for creating new penilaian.
     */
    public function create()
    {
        // Ambil kelas yang sudah dinilai hari ini
        $dinilaiHariIni = TransaksiPenilaian::whereDate('tanggal', today())
                                           ->pluck('kelas_id')
                                           ->toArray();

        // Ambil kelas yang belum dinilai hari ini
        $kelas = Kelas::whereNotIn('id', $dinilaiHariIni)
                      ->orderBy('nama_kelas')
                      ->orderBy('jurusan')
                      ->get();

        if ($kelas->isEmpty()) {
            return redirect()->route('penilai.penilaian.index')
                           ->with('info', 'Semua kelas sudah dinilai hari ini. Silakan coba lagi besok.');
        }

        $kriterias = KriteriaPenilaian::orderBy('bobot', 'desc')->get();
        $totalBobot = $kriterias->sum('bobot');

        return view('penilai.penilaian.create', compact('kelas', 'kriterias', 'totalBobot'));
    }

    /**
     * Store a newly created penilaian.
     */
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'catatan' => 'nullable|string|max:500'
        ]);

        $kriterias = KriteriaPenilaian::all();
        foreach ($kriterias as $kriteria) {
            $validator->sometimes('kriteria_' . $kriteria->id, 'required|numeric|min:0|max:100', function($input) {
                return true;
            });
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            // Cek penilaian hari ini
            $existing = TransaksiPenilaian::where('kelas_id', $request->kelas_id)
                                         ->whereDate('tanggal', today())
                                         ->exists();

            if ($existing) {
                return back()->with('error', 'Kelas ini sudah dinilai hari ini.')
                             ->withInput();
            }

            // Upload foto
            $fotoPath = null;
            if ($request->hasFile('foto_bukti')) {
                $file = $request->file('foto_bukti');
                $filename = 'penilaian_' . time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                $fotoPath = $file->storeAs('penilaian', $filename, 'public');
            }

            // Hitung total skor
            $totalSkor = 0;
            $details = [];

            foreach ($kriterias as $kriteria) {
                $nilai = (int) $request->input('kriteria_' . $kriteria->id, 0);
                $skorAkhir = ($nilai * $kriteria->bobot / 100);
                $totalSkor += $skorAkhir;

                $details[] = [
                    'kriteria_id' => $kriteria->id,
                    'nilai' => $nilai,
                    'skor_akhir' => round($skorAkhir, 2)
                ];
            }

            // Simpan transaksi
            $transaksi = TransaksiPenilaian::create([
                'kelas_id' => $request->kelas_id,
                'user_id' => auth()->id(),
                'tanggal' => today(),
                'total_skor' => round($totalSkor, 2),
                'foto_bukti' => $fotoPath,
                'catatan' => $request->catatan,
                'status' => 'selesai'
            ]);

            // Simpan detail
            foreach ($details as $detail) {
                DetailPenilaian::create([
                    'transaksi_id' => $transaksi->id,
                    'kriteria_id' => $detail['kriteria_id'],
                    'nilai' => $detail['nilai'],
                    'skor_akhir' => $detail['skor_akhir']
                ]);
            }

            DB::commit();

            $kelas = Kelas::find($request->kelas_id);

            return redirect()->route('penilai.penilaian.index')
                           ->with('success', '✅ Penilaian untuk kelas ' . $kelas->nama_kelas . ' ' . $kelas->jurusan . ' berhasil disimpan dengan skor ' . number_format($totalSkor, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing penilaian: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Display the specified penilaian.
     */
    public function show($id)
    {
        $penilaian = TransaksiPenilaian::with(['kelas', 'penilai', 'details.kriteria'])
                                       ->findOrFail($id);

        if ($penilaian->user_id != auth()->id() && auth()->user()->role != 'admin') {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        return view('penilai.penilaian.show', compact('penilaian'));
    }

    /**
     * Show form for editing the specified penilaian.
     */
    public function edit($id)
    {
        $penilaian = TransaksiPenilaian::findOrFail($id);

        if ($penilaian->user_id != auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        if ($penilaian->tanggal->format('Y-m-d') != today()->format('Y-m-d')) {
            return redirect()->route('penilai.penilaian.index')
                           ->with('error', 'Penilaian hanya dapat diedit pada hari yang sama.');
        }

        $kelas = Kelas::all();
        $kriterias = KriteriaPenilaian::orderBy('bobot', 'desc')->get();
        $details = $penilaian->details->keyBy('kriteria_id');

        return view('penilai.penilaian.edit', compact('penilaian', 'kelas', 'kriterias', 'details'));
    }

    /**
     * Update the specified penilaian.
     */
    public function update(Request $request, $id)
    {
        $penilaian = TransaksiPenilaian::findOrFail($id);

        if ($penilaian->user_id != auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        if ($penilaian->tanggal->format('Y-m-d') != today()->format('Y-m-d')) {
            return redirect()->route('penilai.penilaian.index')
                           ->with('error', 'Penilaian hanya dapat diedit pada hari yang sama.');
        }

        $validator = Validator::make($request->all(), [
            'catatan' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $totalSkor = 0;
            $kriterias = KriteriaPenilaian::all();

            foreach ($kriterias as $kriteria) {
                $nilai = (int) $request->input('kriteria_' . $kriteria->id, 0);

                if ($nilai < 0 || $nilai > 100) {
                    return back()->with('error', 'Nilai harus antara 0 - 100');
                }

                $skorAkhir = ($nilai * $kriteria->bobot / 100);
                $totalSkor += $skorAkhir;

                DetailPenilaian::updateOrCreate(
                    [
                        'transaksi_id' => $penilaian->id,
                        'kriteria_id' => $kriteria->id
                    ],
                    [
                        'nilai' => $nilai,
                        'skor_akhir' => round($skorAkhir, 2)
                    ]
                );
            }

            $penilaian->update([
                'total_skor' => round($totalSkor, 2),
                'catatan' => $request->catatan
            ]);

            DB::commit();

            return redirect()->route('penilai.penilaian.index')
                           ->with('success', 'Penilaian berhasil diperbarui dengan skor ' . number_format($totalSkor, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified penilaian.
     */
    public function destroy($id)
    {
        $penilaian = TransaksiPenilaian::findOrFail($id);

        if ($penilaian->user_id != auth()->id() && auth()->user()->role != 'admin') {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        DB::beginTransaction();

        try {
            $penilaian->details()->delete();

            if ($penilaian->foto_bukti && Storage::disk('public')->exists($penilaian->foto_bukti)) {
                Storage::disk('public')->delete($penilaian->foto_bukti);
            }

            $penilaian->delete();

            DB::commit();

            return redirect()->route('penilai.penilaian.index')
                           ->with('success', 'Penilaian berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get available kelas for today's assessment (API).
     */
    public function getAvailableKelas()
    {
        $dinilaiHariIni = TransaksiPenilaian::whereDate('tanggal', today())
                                           ->pluck('kelas_id')
                                           ->toArray();

        $kelas = Kelas::whereNotIn('id', $dinilaiHariIni)
                      ->orderBy('nama_kelas')
                      ->orderBy('jurusan')
                      ->get(['id', 'nama_kelas', 'jurusan', 'wali_kelas']);

        return response()->json([
            'success' => true,
            'data' => $kelas,
            'count' => $kelas->count()
        ]);
    }

    /**
     * Get statistik penilaian (API).
     */
    public function statistik()
    {
        $user = auth()->user();

        $data = [
            'total' => TransaksiPenilaian::where('user_id', $user->id)->count(),
            'rata_rata' => TransaksiPenilaian::where('user_id', $user->id)->avg('total_skor') ?? 0,
            'grafik_bulanan' => TransaksiPenilaian::where('user_id', $user->id)
                ->select(DB::raw('DATE(tanggal) as date'), DB::raw('AVG(total_skor) as avg_score'))
                ->whereBetween('tanggal', [now()->startOfMonth(), now()->endOfMonth()])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'kelas_favorit' => TransaksiPenilaian::where('user_id', $user->id)
                ->select('kelas_id', DB::raw('COUNT(*) as total'))
                ->with('kelas')
                ->groupBy('kelas_id')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get()
        ];

        return response()->json($data);
    }
}
