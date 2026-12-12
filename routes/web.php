<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(Auth::check() ? 'beranda' : 'login'));

// Login / logout
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua halaman di bawah ini wajib login
Route::middleware('auth')->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/katalog', [KatalogController::class, 'katalog'])->name('katalog');
    Route::get('/pencarian', [KatalogController::class, 'pencarian'])->name('pencarian');
    Route::get('/stok', [StokController::class, 'index'])->name('stok');
    Route::post('/stok/tambah', [StokController::class, 'tambah'])->name('stok.tambah');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');

    Route::post('/produk/simpan', [ProdukController::class, 'simpan'])->name('produk.simpan');
    Route::post('/produk/hapus', [ProdukController::class, 'hapus'])->name('produk.hapus');

    Route::post('/transaksi/simpan', [TransaksiController::class, 'simpan'])->name('transaksi.simpan');
    Route::post('/transaksi/batal', [TransaksiController::class, 'batal'])->name('transaksi.batal');
});
