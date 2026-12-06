<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KambingController;
use App\Http\Controllers\KandangController;
use App\Http\Controllers\KondisiFisikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\PerkawinanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SI-MBEK (Sistem Informasi Manajemen & Peternakan Kambing)
|--------------------------------------------------------------------------
| RBAC:
|  - pemilik : dashboard & laporan, CRUD kandang/kambing, baca kondisi fisik/penyakit/perkawinan, kelola akun.
|  - pegawai : lihat kandang, tambah/edit kambing (tanpa hapus), CRUD kondisi fisik/penyakit/perkawinan.
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware(['auth', 'role:pemilik,pegawai'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil akun sendiri (pemilik & pegawai).
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');

    /* ------------------------------ BACA ------------------------------ */

    Route::get('/kandang', [KandangController::class, 'index'])->name('kandang.index');
    Route::get('/kandang/{kandang}', [KandangController::class, 'show'])->name('kandang.show')->whereNumber('kandang');

    Route::get('/kambing', [KambingController::class, 'index'])->name('kambing.index');
    Route::get('/kambing/{kambing}', [KambingController::class, 'show'])->name('kambing.show')->whereNumber('kambing');

    // Input & edit kambing: pemilik dan pegawai.
    Route::resource('kambing', KambingController::class)->only(['create', 'store', 'edit', 'update']);

    Route::get('/perkawinan', [PerkawinanController::class, 'index'])->name('perkawinan.index');
    Route::get('/perkawinan/{perkawinan}', [PerkawinanController::class, 'show'])->name('perkawinan.show')->whereNumber('perkawinan');

    Route::get('kondisi-fisik/terakhir/{kambing}', [KondisiFisikController::class, 'terakhir'])
        ->name('kondisi-fisik.terakhir');
    Route::resource('kondisi-fisik', KondisiFisikController::class)
        ->parameters(['kondisi-fisik' => 'kondisi'])
        ->only(['index']);
    Route::get('kondisi-fisik/{kondisi}', [KondisiFisikController::class, 'show'])
        ->name('kondisi-fisik.show')->whereNumber('kondisi');

    Route::resource('penyakit', PenyakitController::class)
        ->parameters(['penyakit' => 'penyakit'])
        ->only(['index']);
    Route::get('penyakit/{penyakit}', [PenyakitController::class, 'show'])
        ->name('penyakit.show')->whereNumber('penyakit');

    Route::middleware('role:pemilik')->group(function () {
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

    /* ------------------- OPERASIONAL KHUSUS PEMILIK ------------------- */

    Route::middleware('role:pemilik')->group(function () {
        // Kandang: CRUD penuh hanya untuk pemilik.
        Route::get('/kandang/create', [KandangController::class, 'create'])->name('kandang.create');
        Route::post('/kandang', [KandangController::class, 'store'])->name('kandang.store');
        Route::get('/kandang/{kandang}/edit', [KandangController::class, 'edit'])->name('kandang.edit')->whereNumber('kandang');
        Route::put('/kandang/{kandang}', [KandangController::class, 'update'])->name('kandang.update')->whereNumber('kandang');
        Route::delete('/kandang/{kandang}', [KandangController::class, 'destroy'])->name('kandang.destroy')->whereNumber('kandang');

        // Hapus kambing hanya untuk pemilik.
        Route::delete('/kambing/{kambing}', [KambingController::class, 'destroy'])
            ->name('kambing.destroy')->whereNumber('kambing');
    });

    /* --------------------------- OPERASIONAL PEGAWAI -------------------------- */

    Route::middleware('role:pegawai')->group(function () {
        // Perkawinan & kesehatan: pencatatan operasional oleh pegawai.
        Route::resource('perkawinan', PerkawinanController::class)->except(['index', 'show']);

        Route::resource('kondisi-fisik', KondisiFisikController::class)
            ->parameters(['kondisi-fisik' => 'kondisi'])
            ->except(['index', 'show']);

        Route::patch('penyakit/{penyakit}/sembuh', [PenyakitController::class, 'sembuh'])
            ->name('penyakit.sembuh');
        Route::resource('penyakit', PenyakitController::class)
            ->parameters(['penyakit' => 'penyakit'])
            ->except(['index', 'show']);
    });

    /* ------------------------- MANAJEMEN AKUN ------------------------- */

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });
});
