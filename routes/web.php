<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Admin\KriteriaController as AdminKriteriaController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Penilai\PenilaianController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/login');
});

// Route untuk dark mode
Route::post('/toggle-theme', function (Request $request) {
    $theme = $request->theme;
    session(['theme' => $theme]);
    return response()->json(['success' => true, 'theme' => $theme]);
})->name('theme.toggle');

Route::middleware(['auth'])->group(function () {

    // Redirect berdasarkan role
    Route::get('/dashboard', function() {
        $user = auth()->user();
        if ($user->role == 'admin') return redirect('/dashboard/admin');
        if ($user->role == 'penilai') return redirect('/dashboard/penilai');
        if ($user->role == 'guru') return redirect('/dashboard/guru');
        return redirect('/');
    })->name('dashboard');

    // ✅ ADMIN ROUTES - PERBAIKI PARAMETER NAMES
    Route::prefix('dashboard/admin')
         ->middleware(['auth', 'role:admin'])
         ->name('admin.')
         ->group(function () {

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD KELAS - parameter {kelas} bukan {kela}
        Route::resource('kelas', AdminKelasController::class, ['parameters' => [
            'kelas' => 'kelas'
        ]]);
        Route::get('/kelas/{kelas}/assign-wali', [AdminKelasController::class, 'assignWali'])->name('kelas.assign-wali');
        Route::post('/kelas/{kelas}/assign-wali', [AdminKelasController::class, 'storeWali'])->name('kelas.store-wali');

        // CRUD KRITERIA - parameter {kriteria} bukan {kriterium}
        Route::resource('kriteria', AdminKriteriaController::class, ['parameters' => [
            'kriteria' => 'kriteria'
        ]]);

        // CRUD USER - parameter {user}
        Route::resource('users', AdminUserController::class);
        Route::get('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::get('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
    });

    // ✅ PENILAI ROUTES
    Route::prefix('dashboard/penilai')
        ->middleware(['auth', 'role:penilai'])
        ->name('penilai.')
        ->group(function () {

        // Dashboard
        Route::get('/', [App\Http\Controllers\Penilai\DashboardController::class, 'index'])->name('dashboard');

        // CRUD Penilaian
        Route::resource('penilaian', App\Http\Controllers\Penilai\PenilaianController::class);

        // API Routes untuk AJAX
        Route::get('/available-kelas', [App\Http\Controllers\Penilai\PenilaianController::class, 'getAvailableKelas'])->name('available-kelas');
        Route::get('/statistik', [App\Http\Controllers\Penilai\PenilaianController::class, 'statistik'])->name('statistik');

        // Export
        Route::get('/export-pdf', [App\Http\Controllers\Penilai\PenilaianController::class, 'exportPdf'])->name('export-pdf');
    });

    // ✅ GURU ROUTES
    Route::prefix('dashboard/guru')
        ->middleware(['auth', 'role:guru'])
        ->name('guru.')
        ->group(function () {
        Route::get('/', [App\Http\Controllers\Guru\DashboardController::class, 'index'])->name('dashboard');
    });

    // Laporan Routes (untuk guru dan admin)
    Route::prefix('laporan')
        ->middleware(['auth', 'role:admin,guru'])
        ->name('laporan.')
        ->group(function () {
        Route::get('/', [App\Http\Controllers\LaporanController::class, 'index'])->name('index');
        Route::get('/ranking', [App\Http\Controllers\LaporanController::class, 'ranking'])->name('ranking');
        Route::get('/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('export-excel');
    });

    // ✅ LAPORAN ROUTES
    Route::prefix('laporan')
         ->middleware(['auth', 'role:admin,guru'])
         ->name('laporan.')
         ->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/ranking', [LaporanController::class, 'ranking'])->name('ranking');
        Route::get('/export-pdf', [LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('export-excel');
    });

    // ✅ PENGUMUMAN ROUTES
    Route::prefix('pengumuman')
         ->middleware(['auth', 'role:admin'])
         ->name('pengumuman.')
         ->group(function () {
        Route::get('/', [PengumumanController::class, 'index'])->name('index');
        Route::post('/generate', [PengumumanController::class, 'generateOtomatis'])->name('generate');
        Route::delete('/{pengumuman}', [PengumumanController::class, 'destroy'])->name('destroy');
    });

    // ✅ PROFILE ROUTES
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
