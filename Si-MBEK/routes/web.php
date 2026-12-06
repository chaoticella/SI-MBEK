<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KambingController;
use App\Http\Controllers\KandangController;
use App\Http\Controllers\KondisiFisikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\PerkawinanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes - SI-MBEK (Sistem Informasi Manajemen & Peternakan Kambing)
| Modul 1: Manajemen Pengguna & Kandang
| Modul 2: Master Data Kambing & Silsilah/Breeding
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::redirect('/', '/login');
// Authentication Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes (Requires login and active account)
Route::middleware(['auth', 'role:pengelola,pegawai'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Kandang - View Access for both Pengelola and Pegawai
    Route::get('/kandang', [KandangController::class, 'index'])->name('kandang.index');
    Route::get('/kandang/{kandang}', [KandangController::class, 'show'])->name('kandang.show')->whereNumber('kandang');

    // Modul 3 Kesehatan & Pencatatan Penyakit (Terintegrasi)
    Route::get('kondisi-fisik/terakhir/{kambing}', [KondisiFisikController::class, 'terakhir'])
        ->name('kondisi-fisik.terakhir');
    Route::resource('kondisi-fisik', KondisiFisikController::class)
        ->parameters(['kondisi-fisik' => 'kondisi']);

    Route::patch('penyakit/{penyakit}/sembuh', [PenyakitController::class, 'sembuh'])
        ->name('penyakit.sembuh');
    Route::resource('penyakit', PenyakitController::class)
        ->parameters(['penyakit' => 'penyakit']);

    // Modul 2: Data Kambing - View Access for both Pengelola and Pegawai
    Route::get('/kambing', [KambingController::class, 'index'])->name('kambing.index');
    Route::get('/kambing/{kambing}', [KambingController::class, 'show'])->name('kambing.show')->whereNumber('kambing');

    // Modul 2: Pencatatan Perkawinan - View Access for both Pengelola and Pegawai
    Route::get('/perkawinan', [PerkawinanController::class, 'index'])->name('perkawinan.index');
    Route::get('/perkawinan/{perkawinan}', [PerkawinanController::class, 'show'])->name('perkawinan.show')->whereNumber('perkawinan');

    // Restricted Routes for Pengelola / Pemilik Only
    Route::middleware('role:pengelola')->group(function () {
        // Kandang Write Operations
        Route::get('/kandang/create', [KandangController::class, 'create'])->name('kandang.create');
        Route::post('/kandang', [KandangController::class, 'store'])->name('kandang.store');
        Route::get('/kandang/{kandang}/edit', [KandangController::class, 'edit'])->name('kandang.edit')->whereNumber('kandang');
        Route::put('/kandang/{kandang}', [KandangController::class, 'update'])->name('kandang.update')->whereNumber('kandang');
        Route::delete('/kandang/{kandang}', [KandangController::class, 'destroy'])->name('kandang.destroy')->whereNumber('kandang');
        Route::patch('/kandang/{kandang}/toggle-status', [KandangController::class, 'toggleStatus'])->name('kandang.toggle-status')->whereNumber('kandang');

        // Modul 2: Kambing & Perkawinan Write Operations (create, store, edit, update, destroy)
        Route::resource('kambing', KambingController::class)->except(['index', 'show']);
        Route::resource('perkawinan', PerkawinanController::class)->except(['index', 'show']);

        // User Management (Kelola Akun Pengelola & Pegawai)
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Modul 4: Laporan Bulanan & Export Cetak / PDF (Khusus Pengelola)
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/populasi', [LaporanController::class, 'populasi'])->name('populasi');
            Route::get('/kesehatan', [LaporanController::class, 'kesehatan'])->name('kesehatan');
            Route::get('/perkawinan', [LaporanController::class, 'perkawinan'])->name('perkawinan');
            Route::get('/{jenis}/cetak', [LaporanController::class, 'cetak'])
                ->whereIn('jenis', ['populasi', 'kesehatan', 'perkawinan'])
                ->name('cetak');
            Route::get('/{jenis}/pdf', [LaporanController::class, 'pdf'])
                ->whereIn('jenis', ['populasi', 'kesehatan', 'perkawinan'])
                ->name('pdf');
        });
    });
});
