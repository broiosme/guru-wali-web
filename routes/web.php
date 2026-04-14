<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\KolaborasiController;
use App\Http\Controllers\LaporanController;

// 1. Halaman Utama (Redirect ke Dashboard)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 2. Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// 3. Jurnal Pendampingan (Individu & Kelompok)
// Jurnal Pendampingan (Hanya satu blok ini saja)
Route::prefix('jurnal')->name('jurnal.')->group(function () {
    Route::get('/', [JurnalController::class, 'index'])->name('index');
    
    // Route Individu
    Route::post('/store-individu', [JurnalController::class, 'storeIndividu'])->name('storeIndividu');
    Route::put('/update-individu/{id}', [JurnalController::class, 'updateIndividu'])->name('updateIndividu');
    Route::delete('/destroy-individu/{id}', [JurnalController::class, 'destroyIndividu'])->name('destroyIndividu');

    // Route Kelompok
    Route::post('/store-kelompok', [JurnalController::class, 'storeKelompok'])->name('storeKelompok');
    Route::put('/update-kelompok/{id}', [JurnalController::class, 'updateKelompok'])->name('updateKelompok');
    Route::delete('/destroy-kelompok/{id}', [JurnalController::class, 'destroyKelompok'])->name('destroyKelompok');
});

Route::prefix('konsultasi')->name('konsultasi.')->group(function () {
    Route::get('/', [KonsultasiController::class, 'index'])->name('index');
    Route::post('/store', [KonsultasiController::class, 'store'])->name('store');
    Route::put('/update/{id}', [KonsultasiController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [KonsultasiController::class, 'destroy'])->name('destroy');
});

Route::prefix('kolaborasi')->name('kolaborasi.')->group(function () {
    Route::get('/', [KolaborasiController::class, 'index'])->name('index');
    Route::post('/store', [KolaborasiController::class, 'store'])->name('store');
    Route::put('/update/{id}', [KolaborasiController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [KolaborasiController::class, 'destroy'])->name('destroy');
});

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

// Route::put('/jurnal/update-individu/{id}', [JurnalController::class, 'updateIndividu'])->name('jurnal.updateIndividu');

// Route::put('/jurnal/update-kelompok/{id}', [JurnalController::class, 'updateKelompok'])->name('jurnal.updateKelompok');

// 4. Daftar Siswa
Route::resource('siswa', SiswaController::class);

// 5. Konsultasi
Route::resource('konsultasi', KonsultasiController::class);

// 6. Kolaborasi Guru
Route::resource('kolaborasi', KolaborasiController::class);

// 7. Laporan Perkembangan (Sesuai Screenshot 1)
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');