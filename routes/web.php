<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login_tampil'])->name('login');
    Route::post('/login/submit', [AuthController::class, 'login_submit']);
    Route::get('/register', [AuthController::class, 'register_tampil']);
    Route::post('/register/submit', [AuthController::class, 'register_submit']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/pelanggan', [PelangganController::class, 'pelanggan_tampil']);
    Route::get('/pelanggan/tambah', [PelangganController::class, 'pelanggan_tambah']);
    Route::post('/pelanggan/submit', [PelangganController::class, 'pelanggan_submit']);
    Route::post('/hapus/pelanggan/{id}', [PelangganController::class, 'hapus']);
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit']);
    Route::post('/pelanggan/update/{id}', [PelangganController::class, 'edit_submit']);

    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/tambah', [ProdukController::class, 'produk_tambah']);
    Route::post('/produk/submit', [ProdukController::class, 'produk_submit']);
    Route::post('/hapus/produk/{id}', [ProdukController::class, 'hapus']);
    Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);
    Route::post('/produk/edit/submit/{id}', [ProdukController::class, 'edit_submit']);

    Route::get('/pembelian', [PembelianController::class, 'index']);
    Route::get('/pembelian/tambah', [PembelianController::class, 'pembelian_tambah']);
    Route::post('/pembelian/submit', [PembelianController::class, 'pembelian_submit']);
    Route::post('/pembelian/hapus/{id}', [PembelianController::class, 'hapus']);
    Route::get('/pembelian/detail/{id}', [PembelianController::class, 'detail']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
