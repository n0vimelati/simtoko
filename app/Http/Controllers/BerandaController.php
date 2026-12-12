<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Support\Fmt;

class BerandaController extends Controller
{
    public function index()
    {
        $jumlah = Produk::count();
        $menipis = Produk::where('stok', '<=', Fmt::BATAS_MENIPIS)->count();
        $hariIni = (int) Transaksi::where('status', 'Lunas')
            ->whereBetween('tanggal', [now()->startOfDay(), now()->endOfDay()])
            ->sum('total');

        $transaksi = Transaksi::with('items')->orderByDesc('tanggal')->orderByDesc('id')->limit(6)->get();
        $rendah = Produk::orderBy('stok')->orderBy('nama')->limit(6)->get(['nama', 'stok']);

        return view('beranda', compact('jumlah', 'menipis', 'hariIni', 'transaksi', 'rendah'));
    }
}
