<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\BiayaTetapController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ===== Pemilik & Staf: transaksi dan stok =====
    Route::middleware('role:owner,staff')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show']);
        Route::patch('penjualan/{penjualan}/status', [PenjualanController::class, 'ubahStatus'])->name('penjualan.status');

        Route::get('bahan-baku', [BahanBakuController::class, 'index'])->name('bahan-baku.index');
    });

    // ===== Pemilik saja: data master, belanja, laporan, pengguna =====
    Route::middleware('role:owner')->group(function () {
        Route::resource('bahan-baku', BahanBakuController::class)
            ->except(['index', 'show'])->parameters(['bahan-baku' => 'bahanBaku']);
        Route::resource('menu', MenuController::class)->except(['show']);
        Route::resource('biaya-tetap', BiayaTetapController::class)
            ->except(['show'])->parameters(['biaya-tetap' => 'biayaTetap']);
        Route::resource('pengguna', UserController::class)
            ->except(['show'])->parameters(['pengguna' => 'user']);
        Route::resource('pembelian', PembelianController::class)->only(['index', 'create', 'store']);

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('penjualan', [LaporanController::class, 'penjualan'])->name('penjualan');
            Route::get('stok', [LaporanController::class, 'stok'])->name('stok');
            Route::get('hpp', [LaporanController::class, 'hpp'])->name('hpp');
        });
    });
});
