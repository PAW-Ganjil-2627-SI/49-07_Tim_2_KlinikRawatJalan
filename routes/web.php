<?php

use App\Http\Controllers\DokterController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::resource('ruangan', RuanganController::class)->except(['show', 'destroy']);
    Route::resource('dokter', DokterController::class)->except(['destroy']);
    Route::resource('pasien', PasienController::class)->except(['show', 'destroy']);
    Route::resource('obat', ObatController::class)->except(['show', 'destroy']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('ruangan/{ruangan}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');
    Route::delete('dokter/{dokter}', [DokterController::class, 'destroy'])->name('dokter.destroy');
    Route::delete('pasien/{pasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');
    Route::delete('obat/{obat}', [ObatController::class, 'destroy'])->name('obat.destroy');
});

require __DIR__ . '/auth.php';
