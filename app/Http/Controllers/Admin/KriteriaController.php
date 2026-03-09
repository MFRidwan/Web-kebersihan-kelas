<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KriteriaPenilaian;
use App\Models\DetailPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KriteriaController extends Controller
{
    /**
     * Display a listing of kriteria with search & filter.
     */
    public function index(Request $request)
    {
        $query = KriteriaPenilaian::query();

        // 🔍 FITUR SEARCH (Nama Kriteria, Deskripsi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_kriteria', 'LIKE', "%{$search}%")
                  ->orWhere('deskripsi', 'LIKE', "%{$search}%");
            });
        }

        // 🔍 FILTER TIPE
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        // 🔍 FILTER BOBOT (Range)
        if ($request->filled('bobot_min')) {
            $query->where('bobot', '>=', $request->bobot_min);
        }

        if ($request->filled('bobot_max')) {
            $query->where('bobot', '<=', $request->bobot_max);
        }

        // 🔍 SORTING
        $sortField = $request->get('sort_by', 'bobot');
        $sortOrder = $request->get('sort_order', 'desc');

        if (in_array($sortField, ['nama_kriteria', 'bobot', 'tipe', 'created_at'])) {
            $query->orderBy($sortField, $sortOrder);
        } else {
            $query->orderBy('bobot', 'desc');
        }

        $kriterias = $query->paginate(10)->withQueryString();

        // Untuk filter dropdown
        $tipeList = KriteriaPenilaian::distinct()->pluck('tipe');
        $totalBobot = KriteriaPenilaian::sum('bobot');
        $sisaBobot = 100 - $totalBobot;

        return view('admin.kriteria.index', compact('kriterias', 'totalBobot', 'sisaBobot', 'tipeList'));
    }

    /**
     * Show form for creating new kriteria.
     */
    public function create()
    {
        $totalBobot = KriteriaPenilaian::sum('bobot');
        $sisaBobot = 100 - $totalBobot;

        return view('admin.kriteria.create', compact('totalBobot', 'sisaBobot'));
    }

    /**
     * Store a newly created kriteria.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'bobot' => 'required|integer|min:1|max:100',
            'tipe' => 'required|in:kebersihan,keindahan,ketertiban,keamanan,kekeluargaan'
        ], [
            'nama_kriteria.required' => 'Nama kriteria harus diisi',
            'bobot.required' => 'Bobot harus diisi',
            'bobot.min' => 'Bobot minimal 1',
            'bobot.max' => 'Bobot maksimal 100',
            'tipe.required' => 'Tipe kriteria harus dipilih'
        ]);

        // Cek total bobot
        $totalBobot = KriteriaPenilaian::sum('bobot') + $request->bobot;
        if ($totalBobot > 100) {
            return back()->with('error', 'Total bobot tidak boleh melebihi 100%. Saat ini ' . ($totalBobot - $request->bobot) . '%, anda menambah ' . $request->bobot . '% menjadi ' . $totalBobot . '%')
                         ->withInput();
        }

        try {
            $kriteria = KriteriaPenilaian::create([
                'nama_kriteria' => $request->nama_kriteria,
                'deskripsi' => $request->deskripsi,
                'bobot' => $request->bobot,
                'tipe' => $request->tipe
            ]);

            return redirect()->route('admin.kriteria.index')
                           ->with('success', 'Kriteria "' . $kriteria->nama_kriteria . '" berhasil ditambahkan dengan bobot ' . $kriteria->bobot . '%');

        } catch (\Exception $e) {
            Log::error('Error creating kriteria: ' . $e->getMessage());

            return back()->with('error', 'Gagal menambah kriteria: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Show form for editing the specified kriteria.
     */
    public function edit(KriteriaPenilaian $kriteria)
    {
        $totalBobot = KriteriaPenilaian::where('id', '!=', $kriteria->id)->sum('bobot');
        $sisaBobot = 100 - $totalBobot;

        return view('admin.kriteria.edit', compact('kriteria', 'totalBobot', 'sisaBobot'));
    }

    /**
     * Update the specified kriteria.
     */
    public function update(Request $request, KriteriaPenilaian $kriteria)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'bobot' => 'required|integer|min:1|max:100',
            'tipe' => 'required|in:kebersihan,keindahan,ketertiban,keamanan,kekeluargaan'
        ]);

        // Cek total bobot
        $totalBobotLain = KriteriaPenilaian::where('id', '!=', $kriteria->id)->sum('bobot');
        $totalBobotBaru = $totalBobotLain + $request->bobot;

        if ($totalBobotBaru > 100) {
            return back()->with('error', 'Total bobot tidak boleh melebihi 100%. Kriteria lain total ' . $totalBobotLain . '%, anda mengubah menjadi ' . $request->bobot . '% (total ' . $totalBobotBaru . '%)')
                         ->withInput();
        }

        try {
            $kriteria->update([
                'nama_kriteria' => $request->nama_kriteria,
                'deskripsi' => $request->deskripsi,
                'bobot' => $request->bobot,
                'tipe' => $request->tipe
            ]);

            return redirect()->route('admin.kriteria.index')
                           ->with('success', 'Kriteria "' . $kriteria->nama_kriteria . '" berhasil diperbarui.');

        } catch (\Exception $e) {
            Log::error('Error updating kriteria: ' . $e->getMessage());

            return back()->with('error', 'Gagal mengupdate kriteria: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Remove the specified kriteria.
     */
    public function destroy(KriteriaPenilaian $kriteria)
    {
        DB::beginTransaction();

        try {
            // Cek apakah kriteria sudah digunakan dalam penilaian
            $usedCount = DetailPenilaian::where('kriteria_id', $kriteria->id)->count();

            if ($usedCount > 0) {
                return back()->with('error', 'Kriteria "' . $kriteria->nama_kriteria . '" tidak dapat dihapus karena sudah digunakan dalam ' . $usedCount . ' penilaian.');
            }

            $kriteria->delete();

            DB::commit();

            return redirect()->route('admin.kriteria.index')
                           ->with('success', 'Kriteria "' . $kriteria->nama_kriteria . '" berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting kriteria: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus kriteria: ' . $e->getMessage());
        }
    }
}
