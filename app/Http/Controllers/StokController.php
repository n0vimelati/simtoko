<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->orderBy('stok')->orderBy('nama')->get();
        return view('stok', compact('produk'));
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1|max:100000',
        ], [
            'jumlah.required' => 'Jumlah stok masuk wajib diisi.',
            'jumlah.integer' => 'Jumlah stok masuk harus angka bulat.',
            'jumlah.min' => 'Jumlah stok masuk minimal 1.',
        ]);

        Produk::where('id', $data['id'])->increment('stok', (int) $data['jumlah']);
        return redirect()->route('stok')->with('success', 'Stok bertambah ' . (int) $data['jumlah'] . ' pcs.');
    }
}
