<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OperasionalController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\Wa\InboundController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
});

Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');

// Webhook bot WhatsApp (dari wa-bridge lokal) — dilindungi token, bukan sesi.
Route::post('/api/wa/inbound', [InboundController::class, 'store']);

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('dashboard'));

    Route::get('/stats', [StatsController::class, 'index']);

    Route::post('/absensi/quick', [AbsensiController::class, 'quick']);

    Route::post('/absensi/quick', [AbsensiController::class, 'quick']);

    Route::patch('/operasional/{operasional}/status', [OperasionalController::class, 'updateStatus'])
        ->name('operasional.update-status');

    Route::resource('karyawan', KaryawanController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('absensi', AbsensiController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('operasional', OperasionalController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('inventaris', InventarisController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameter('inventaris', 'inventaris');
});
