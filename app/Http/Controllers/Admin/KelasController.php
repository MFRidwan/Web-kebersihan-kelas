<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use App\Models\TransaksiPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KelasController extends Controller
{
    /**
     * Display a listing of kelas with search & filter.
     */
    public function index(Request $request)
    {
        $query = Kelas::withCount(['users', 'penilaians']);

        // 🔍 FITUR SEARCH (Nama Kelas, Jurusan, Wali Kelas)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_kelas', 'LIKE', "%{$search}%")
                  ->orWhere('jurusan', 'LIKE', "%{$search}%")
                  ->orWhere('wali_kelas', 'LIKE', "%{$search}%");
            });
        }

        // 🔍 FILTER JURUSAN
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        // 🔍 FILTER TINGKAT KELAS (X, XI, XII)
        if ($request->filled('tingkat')) {
            $query->where('nama_kelas', $request->tingkat);
        }

        // 🔍 FILTER STATUS WALI KELAS
        if ($request->filled('status_wali')) {
            if ($request->status_wali == 'ada') {
                $query->whereNotNull('wali_kelas');
            } elseif ($request->status_wali == 'tidak_ada') {
                $query->whereNull('wali_kelas');
            }
        }

        $kelas = $query->orderBy('nama_kelas')
                       ->orderBy('jurusan')
                       ->paginate(10)
                       ->withQueryString();

        // Untuk dropdown filter
        $jurusanList = Kelas::distinct()->pluck('jurusan');
        $tingkatList = Kelas::distinct()->pluck('nama_kelas');

        return view('admin.kelas.index', compact('kelas', 'jurusanList', 'tingkatList'));
    }

    /**
     * Show form for creating new kelas.
     */
    public function create()
    {
        $guruTersedia = User::where('role', 'guru')
                            ->whereNull('kelas_id')
                            ->orderBy('name')
                            ->get();

        return view('admin.kelas.create', compact('guruTersedia'));
    }

    /**
     * Store a newly created kelas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|in:X,XI,XII',
            'jurusan' => 'required|string|max:100',
            'wali_kelas' => 'nullable|string|max:255',
            'total_siswa' => 'nullable|integer|min:0|max:100',
            'guru_id' => 'nullable|exists:users,id'
        ], [
            'nama_kelas.required' => 'Nama kelas harus dipilih',
            'jurusan.required' => 'Jurusan harus diisi',
            'total_siswa.integer' => 'Total siswa harus berupa angka',
            'total_siswa.max' => 'Total siswa maksimal 100'
        ]);

        DB::beginTransaction();

        try {
            $kelas = Kelas::create([
                'nama_kelas' => $request->nama_kelas,
                'jurusan' => $request->jurusan,
                'wali_kelas' => $request->wali_kelas,
                'total_siswa' => $request->total_siswa ?? 0
            ]);

            // Jika pilih guru sebagai wali kelas
            if ($request->filled('guru_id')) {
                $guru = User::find($request->guru_id);
                if ($guru) {
                    $guru->kelas_id = $kelas->id;
                    $guru->save();

                    // Update nama wali kelas
                    $kelas->wali_kelas = $guru->name;
                    $kelas->save();
                }
            }

            DB::commit();

            return redirect()->route('admin.kelas.index')
                           ->with('success', 'Kelas ' . $kelas->nama_kelas . ' ' . $kelas->jurusan . ' berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating kelas: ' . $e->getMessage());

            return back()->with('error', 'Gagal menambah kelas: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Show form for editing the specified kelas.
     */
    public function edit(Kelas $kelas)
    {
        $guruTersedia = User::where('role', 'guru')
                            ->where(function($query) use ($kelas) {
                                $query->whereNull('kelas_id')
                                      ->orWhere('kelas_id', $kelas->id);
                            })
                            ->orderBy('name')
                            ->get();

        return view('admin.kelas.edit', compact('kelas', 'guruTersedia'));
    }

    /**
     * Update the specified kelas.
     */
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required|in:X,XI,XII',
            'jurusan' => 'required|string|max:100',
            'wali_kelas' => 'nullable|string|max:255',
            'total_siswa' => 'nullable|integer|min:0|max:100',
            'guru_id' => 'nullable|exists:users,id'
        ]);

        DB::beginTransaction();

        try {
            $kelas->update([
                'nama_kelas' => $request->nama_kelas,
                'jurusan' => $request->jurusan,
                'wali_kelas' => $request->wali_kelas,
                'total_siswa' => $request->total_siswa ?? 0
            ]);

            // Update wali kelas jika ada guru yang dipilih
            if ($request->filled('guru_id')) {
                // Hapus kelas_id dari guru sebelumnya
                User::where('kelas_id', $kelas->id)->update(['kelas_id' => null]);

                // Set guru baru
                $guru = User::find($request->guru_id);
                if ($guru) {
                    $guru->kelas_id = $kelas->id;
                    $guru->save();

                    // Update nama wali kelas
                    $kelas->wali_kelas = $guru->name;
                    $kelas->save();
                }
            }

            DB::commit();

            return redirect()->route('admin.kelas.index')
                           ->with('success', 'Kelas ' . $kelas->nama_kelas . ' ' . $kelas->jurusan . ' berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating kelas: ' . $e->getMessage());

            return back()->with('error', 'Gagal mengupdate kelas: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Remove the specified kelas.
     */
    public function destroy(Kelas $kelas)
    {
        DB::beginTransaction();

        try {
            // Cek apakah kelas memiliki penilaian
            $penilaianCount = TransaksiPenilaian::where('kelas_id', $kelas->id)->count();

            if ($penilaianCount > 0) {
                return back()->with('error', 'Kelas tidak dapat dihapus karena sudah memiliki ' . $penilaianCount . ' data penilaian.');
            }

            // Hapus relasi dengan guru
            User::where('kelas_id', $kelas->id)->update(['kelas_id' => null]);

            // Hapus kelas
            $kelas->delete();

            DB::commit();

            return redirect()->route('admin.kelas.index')
                           ->with('success', 'Kelas ' . $kelas->nama_kelas . ' ' . $kelas->jurusan . ' berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting kelas: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus kelas: ' . $e->getMessage());
        }
    }

    /**
     * Show form to assign wali kelas.
     */
    public function assignWali(Kelas $kelas)
    {
        $guruTersedia = User::where('role', 'guru')
                            ->orderBy('name')
                            ->get()
                            ->map(function($guru) use ($kelas) {
                                $guru->status = $guru->kelas_id == $kelas->id ? 'current' : ($guru->kelas_id ? 'other' : 'available');
                                return $guru;
                            });

        return view('admin.kelas.assign-wali', compact('kelas', 'guruTersedia'));
    }

    /**
     * Store wali kelas assignment.
     */
    public function storeWali(Request $request, Kelas $kelas)
    {
        $request->validate([
            'guru_id' => 'required|exists:users,id'
        ]);

        DB::beginTransaction();

        try {
            // Hapus kelas_id dari guru sebelumnya
            User::where('kelas_id', $kelas->id)->update(['kelas_id' => null]);

            // Set guru baru
            $guru = User::find($request->guru_id);
            $guru->kelas_id = $kelas->id;
            $guru->save();

            // Update nama wali kelas
            $kelas->wali_kelas = $guru->name;
            $kelas->save();

            DB::commit();

            return redirect()->route('admin.kelas.index')
                           ->with('success', 'Wali kelas untuk ' . $kelas->nama_kelas . ' ' . $kelas->jurusan . ' berhasil ditetapkan: ' . $guru->name);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error assigning wali kelas: ' . $e->getMessage());

            return back()->with('error', 'Gagal menetapkan wali kelas: ' . $e->getMessage());
        }
    }
}
