<?php

use App\Http\Controllers\Api\DokterController;
use Illuminate\Support\Facades\Route;

// Semua alamat di file ini otomatis diawali /api
Route::name('api.')->group(function () {
    Route::apiResource('dokter', DokterController::class);
});
