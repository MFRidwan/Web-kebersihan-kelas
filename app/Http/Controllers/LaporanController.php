<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenilaian;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Display laporan with search & filter.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = TransaksiPenilaian::with(['kelas', 'penilai']);

        // 🔍 FILTER UNTUK GURU (hanya kelasnya sendiri)
        if ($user->role == 'guru' && $user->kelas_id) {
            $query->where('kelas_id', $user->kelas_id);
        }

        // 🔍 FILTER TANGGAL
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        // 🔍 FILTER KELAS (untuk admin, atau guru jika ingin lihat kelas lain - opsional)
        if ($request->filled('kelas_id') && $user->role == 'admin') {
            $query->where('kelas_id', $request->kelas_id);
        }

        // 🔍 FILTER PENILAI
        if ($request->filled('penilai')) {
            $query->whereHas('penilai', function($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->penilai}%");
            });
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

        $laporans = $query->paginate(15)->withQueryString();

        // Untuk filter dropdown (hanya kelas milik guru jika role guru)
        if ($user->role == 'admin') {
            $kelas = Kelas::orderBy('nama_kelas')->get();
        } else {
            $kelas = Kelas::where('id', $user->kelas_id)->get();
        }

        $penilai = User::where('role', 'penilai')->orderBy('name')->get();

        // Statistik untuk guru (kelasnya sendiri)
        if ($user->role == 'guru' && $user->kelas_id) {
            $statistik = [
                'total_penilaian' => TransaksiPenilaian::where('kelas_id', $user->kelas_id)->count(),
                'rata_rata_skor' => TransaksiPenilaian::where('kelas_id', $user->kelas_id)->avg('total_skor') ?? 0,
                'skor_tertinggi' => TransaksiPenilaian::where('kelas_id', $user->kelas_id)->max('total_skor') ?? 0,
                'skor_terendah' => TransaksiPenilaian::where('kelas_id', $user->kelas_id)->min('total_skor') ?? 0
            ];
        } else {
            $statistik = [
                'total_penilaian' => $laporans->total(),
                'rata_rata_skor' => $laporans->avg('total_skor') ?? 0,
                'skor_tertinggi' => $laporans->max('total_skor') ?? 0,
                'skor_terendah' => $laporans->min('total_skor') ?? 0
            ];
        }

        return view('laporan.index', compact('laporans', 'kelas', 'penilai', 'statistik'));
    }

    /**
     * Display ranking kelas with search.
     */
    public function ranking(Request $request)
{
    $user = auth()->user();

    $query = Kelas::with(['penilaians' => function($q) {
        $q->latest()->limit(1);
    }]);

    // 🔍 SEARCH KELAS
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_kelas', 'LIKE', "%{$search}%")
              ->orWhere('jurusan', 'LIKE', "%{$search}%");
        });
    }

    // 🔍 FILTER JURUSAN
    if ($request->filled('jurusan')) {
        $query->where('jurusan', $request->jurusan);
    }

    // 🔍 FILTER TINGKAT
    if ($request->filled('tingkat')) {
        $query->where('nama_kelas', $request->tingkat);
    }

    $kelas = $query->get()->map(function($kelas) use ($user) {
        $lastPenilaian = $kelas->penilaians->first();
        $kelas->total_skor = $lastPenilaian ? $lastPenilaian->total_skor : 0;
        $kelas->tanggal_penilaian = $lastPenilaian ? $lastPenilaian->tanggal : null;
        $kelas->jumlah_penilaian = $kelas->penilaians()->count();
        $kelas->rata_rata = $kelas->penilaians()->avg('total_skor') ?? 0;
        $kelas->is_kelas_saya = ($user->role == 'guru' && $user->kelas_id == $kelas->id);
        return $kelas;
    })->sortByDesc('total_skor');

    // Untuk filter dropdown
    $jurusanList = Kelas::distinct()->pluck('jurusan');
    $tingkatList = Kelas::distinct()->pluck('nama_kelas');

    // ✅ PERHATIKAN: DI SINI NAMA VARIABELNYA ADALAH $kelas
    return view('laporan.ranking', compact('kelas', 'jurusanList', 'tingkatList'));
}

    /**
     * Export laporan to PDF.
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();

        $query = TransaksiPenilaian::with(['kelas', 'penilai']);

        if ($user->role == 'guru' && $user->kelas_id) {
            $query->where('kelas_id', $user->kelas_id);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('kelas_id') && $user->role == 'admin') {
            $query->where('kelas_id', $request->kelas_id);
        }

        $laporans = $query->orderBy('tanggal', 'desc')->get();

        $pdf = \PDF::loadView('laporan.pdf', [
            'laporans' => $laporans,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'user' => $user
        ]);

        return $pdf->download('laporan-penilaian-' . date('Y-m-d') . '.pdf');
    }
}
