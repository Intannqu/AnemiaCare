<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InformasiAnemiaController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SkriningController;
use App\Http\Controllers\Admin\GejalaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================
// INFORMASI ANEMIA / HOME
// =========================

Route::get('/', HomeController::class)->name('home');

// =========================
// TENTANG SISTEM
// =========================

Route::get('/tentang-sistem', function () {
    return view('tentang-sistem');
})->name('tentang.sistem');

// =========================
// SKRINING & HASIL DETEKSI (terbuka tanpa login)
// =========================

Route::get('/skrining', [SkriningController::class, 'create'])->name('skrining');
Route::post('/skrining', [SkriningController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('skrining.proses');
Route::get('/hasil-deteksi/{screening}', [SkriningController::class, 'show'])->name('hasil.deteksi');

// =========================
// LOGIN & LOGOUT ADMIN
// =========================

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.proses');
Route::match(['get', 'post'], '/logout', [LoginController::class, 'destroy'])->name('logout');

// =========================
// ADMIN
// =========================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/informasi-anemia', [InformasiAnemiaController::class, 'index'])->name('informasi-anemia');
    Route::post('/informasi-anemia', [InformasiAnemiaController::class, 'store'])->name('informasi-anemia.store');
    Route::put('/informasi-anemia/{informasi}', [InformasiAnemiaController::class, 'update'])->name('informasi-anemia.update');
    Route::delete('/informasi-anemia/{informasi}', [InformasiAnemiaController::class, 'destroy'])->name('informasi-anemia.destroy');

    Route::get('/data-gejala', [GejalaController::class, 'index'])->name('data-gejala');
    Route::post('/data-gejala', [GejalaController::class, 'store'])->name('data-gejala.store');
    Route::put('/data-gejala/{gejala}', [GejalaController::class, 'update'])->name('data-gejala.update');
    Route::delete('/data-gejala/{gejala}', [GejalaController::class, 'destroy'])->name('data-gejala.destroy');

    Route::get('/riwayat-pasien', [RiwayatController::class, 'index'])->name('riwayat');
    Route::delete('/riwayat-pasien/{screening}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');
    Route::post('/riwayat-pasien/hapus', [RiwayatController::class, 'destroyMany'])->name('riwayat.destroy-many');
});
