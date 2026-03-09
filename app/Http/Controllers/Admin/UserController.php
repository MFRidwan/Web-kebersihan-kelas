<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of users with search & filter.
     */
    public function index(Request $request)
    {
        $query = User::with('kelas');

        // 🔍 FITUR SEARCH (Nama, Email, NIP)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('nip', 'LIKE', "%{$search}%");
            });
        }

        // 🔍 FILTER ROLE
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // 🔍 FILTER STATUS
        if ($request->filled('status')) {
            $isActive = $request->status === 'aktif' ? 1 : 0;
            $query->where('is_active', $isActive);
        }

        // 🔍 FILTER KELAS
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // 🔍 SORTING
        $sortField = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        if (in_array($sortField, ['name', 'email', 'role', 'created_at'])) {
            $query->orderBy($sortField, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $users = $query->paginate(10)->withQueryString();

        // Untuk filter dropdown
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $roleList = ['admin', 'penilai', 'guru'];

        return view('admin.users.index', compact('users', 'kelasList', 'roleList'));
    }

    /**
     * Show form for creating new user.
     */
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->orderBy('jurusan')->get();
        $roles = ['admin', 'penilai', 'guru'];

        return view('admin.users.create', compact('kelas', 'roles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,penilai,guru',
            'nip' => 'nullable|string|max:50|unique:users,nip',
            'kelas_id' => 'nullable|exists:kelas,id',
            'is_active' => 'nullable|boolean'
        ], [
            'name.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'role.required' => 'Role harus dipilih',
            'nip.unique' => 'NIP sudah terdaftar'
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'nip' => $request->nip,
                'kelas_id' => $request->kelas_id,
                'is_active' => $request->has('is_active') ? true : false
            ]);

            DB::commit();

            return redirect()->route('admin.users.index')
                           ->with('success', 'User ' . $user->name . ' berhasil ditambahkan. Password: ' . $request->password);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating user: ' . $e->getMessage());

            return back()->with('error', 'Gagal menambah user: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Show form for editing the specified user.
     */
    public function edit(User $user)
    {
        $kelas = Kelas::orderBy('nama_kelas')->orderBy('jurusan')->get();
        $roles = ['admin', 'penilai', 'guru'];

        return view('admin.users.edit', compact('user', 'kelas', 'roles'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,penilai,guru',
            'nip' => 'nullable|string|max:50|unique:users,nip,' . $user->id,
            'kelas_id' => 'nullable|exists:kelas,id',
            'password' => 'nullable|min:8',
            'is_active' => 'nullable|boolean'
        ]);

        DB::beginTransaction();

        try {
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'nip' => $request->nip,
                'kelas_id' => $request->kelas_id,
                'is_active' => $request->has('is_active') ? true : false
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            DB::commit();

            $message = 'User ' . $user->name . ' berhasil diperbarui.';
            if ($request->filled('password')) {
                $message .= ' Password baru: ' . $request->password;
            }

            return redirect()->route('admin.users.index')
                           ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating user: ' . $e->getMessage());

            return back()->with('error', 'Gagal mengupdate user: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Cegah hapus admin terakhir
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus admin terakhir.');
            }
        }

        DB::beginTransaction();

        try {
            // Cek apakah user memiliki data terkait
            if ($user->role === 'penilai' && $user->penilaians()->count() > 0) {
                return back()->with('error', 'User tidak dapat dihapus karena sudah melakukan ' . $user->penilaians()->count() . ' penilaian.');
            }

            if ($user->role === 'guru' && $user->kelas_id) {
                // Lepaskan wali kelas
                Kelas::where('id', $user->kelas_id)->update(['wali_kelas' => null]);
            }

            $user->delete();

            DB::commit();

            return redirect()->route('admin.users.index')
                           ->with('success', 'User ' . $user->name . ' berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting user: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user)
    {
        // Cegah nonaktifkan admin terakhir
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->where('is_active', true)->count();
            if ($adminCount <= 1 && $user->is_active) {
                return back()->with('error', 'Tidak dapat menonaktifkan admin terakhir.');
            }
        }

        try {
            $user->is_active = !$user->is_active;
            $user->save();

            $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return redirect()->route('admin.users.index')
                           ->with('success', 'User ' . $user->name . ' berhasil ' . $status . '.');

        } catch (\Exception $e) {
            Log::error('Error toggling user status: ' . $e->getMessage());

            return back()->with('error', 'Gagal mengubah status user: ' . $e->getMessage());
        }
    }

    /**
     * Reset user password to default.
     */
    public function resetPassword(User $user)
    {
        $newPassword = 'password123';

        try {
            $user->password = Hash::make($newPassword);
            $user->save();

            return redirect()->route('admin.users.index')
                           ->with('success', 'Password user ' . $user->name . ' berhasil direset menjadi ' . $newPassword . '.');

        } catch (\Exception $e) {
            Log::error('Error resetting password: ' . $e->getMessage());

            return back()->with('error', 'Gagal mereset password: ' . $e->getMessage());
        }
    }
}
