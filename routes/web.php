<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PengaturanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Requires Authentication)
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Santri Routes (Hanya Pengurus)
    Route::middleware(['role:pengurus'])->group(function () {
        Route::resource('santri', SantriController::class);
        Route::resource('users', UserController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('mata-pelajaran', MataPelajaranController::class);
        Route::resource('jadwal', JadwalController::class);

        // Pengaturan
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan/update', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });

    // Absensi Routes (Pengurus & Pengajar)
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/input/{jadwal_id}', [AbsensiController::class, 'input'])->name('absensi.input');
    Route::post('/absensi/store/{jadwal_id}', [AbsensiController::class, 'store'])->name('absensi.store');

    // Laporan Routes (Pengurus & Pengajar)
    Route::get('/absensi/laporan', [AbsensiController::class, 'laporan'])->name('absensi.laporan');
    Route::post('/absensi/generate-laporan', [AbsensiController::class, 'generateLaporan'])->name('absensi.generate');
});
