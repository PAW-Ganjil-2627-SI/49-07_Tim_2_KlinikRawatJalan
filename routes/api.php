<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DokterController as ApiDokterController;
use App\Http\Controllers\Api\ObatController as ApiObatController;
use App\Http\Controllers\Api\RuanganController as ApiRuanganController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login');

    Route::apiResource('ruangan', ApiRuanganController::class)->only(['index', 'store', 'show']);
    Route::apiResource('dokter', ApiDokterController::class);
    Route::apiResource('obat', ApiObatController::class);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::put('/ruangan/{ruangan}', [ApiRuanganController::class, 'update'])
            ->middleware('role:admin,petugas')->can('update', 'ruangan')->name('ruangan.update');
        Route::delete('/ruangan/{ruangan}', [ApiRuanganController::class, 'destroy'])
            ->middleware('role:admin')->can('delete', 'ruangan')->name('ruangan.destroy');
    });
});
