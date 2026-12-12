<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function katalog(Request $request)
    {
        $sorts = [
            'nama_asc' => ['Nama A-Z', 'nama', 'asc'],
            'nama_desc' => ['Nama Z-A', 'nama', 'desc'],
            'harga_asc' => ['Harga Terendah', 'harga', 'asc'],
            'harga_desc' => ['Harga Tertinggi', 'harga', 'desc'],
            'stok_asc' => ['Stok Tersedikit', 'stok', 'asc'],
        ];
        $urut = $request->query('urut', 'nama_asc');
        if (!isset($sorts[$urut])) {
            $urut = 'nama_asc';
        }

        $produk = Produk::with('kategori')
            ->orderBy($sorts[$urut][1], $sorts[$urut][2])
            ->orderBy('id')
            ->get();

        return view('katalog', compact('produk', 'sorts', 'urut'));
    }

    public function pencarian(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriList = Kategori::orderBy('id')->get();
        $kid = (int) $request->query('kategori', 0);
        $namaKat = 'Semua Kategori';
        foreach ($kategoriList as $k) {
            if ($k->id === $kid) {
                $namaKat = $k->nama;
            }
        }
        if ($namaKat === 'Semua Kategori') {
            $kid = 0;
        }

        $query = Produk::with('kategori');
        if ($kid) {
            $query->where('kategori_id', $kid);
        }
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function ($w) use ($like) {
                $w->where('nama', 'like', $like)
                  ->orWhere('kode_sku', 'like', $like)
                  ->orWhereHas('kategori', fn ($k) => $k->where('nama', 'like', $like));
            });
        }
        $produk = $query->orderBy('nama')->get();

        return view('pencarian', compact('produk', 'q', 'kid', 'namaKat', 'kategoriList'));
    }
}
