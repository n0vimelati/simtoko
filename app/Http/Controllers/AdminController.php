<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;

class AdminController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->orderByDesc('id')->get();
        $transaksi = Transaksi::with('items')->orderByDesc('tanggal')->orderByDesc('id')->limit(30)->get();
        $pilihan = Produk::where('stok', '>', 0)->orderBy('nama')->get(['id', 'nama', 'harga', 'stok']);
        $kategoriList = Kategori::orderBy('id')->get();

        return view('admin', compact('produk', 'transaksi', 'pilihan', 'kategoriList'));
    }
}
