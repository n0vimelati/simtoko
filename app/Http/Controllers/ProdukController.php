<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    /** Tambah (tanpa id) atau ubah (dengan id) produk. */
    public function simpan(Request $request)
    {
        $id = (int) $request->input('id');

        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'kategori_id' => 'required|exists:kategori,id',
            'kode_sku' => ['required', 'max:40', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('produk', 'kode_sku')->ignore($id ?: null)],
            'harga' => 'required|integer|min:0|max:100000000',
            'stok' => 'required|integer|min:0|max:1000000',
            'deskripsi' => 'nullable|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute terlalu besar / panjang (maks :max).',
            'kode_sku.unique' => 'Kode SKU sudah dipakai produk lain.',
            'kode_sku.regex' => 'Kode SKU hanya boleh huruf, angka, titik, strip, dan garis bawah.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus PNG atau JPG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'kategori_id.exists' => 'Kategori tidak valid.',
        ], [
            'nama' => 'Nama produk',
            'kategori_id' => 'Kategori',
            'kode_sku' => 'Kode SKU',
            'harga' => 'Harga',
            'stok' => 'Stok',
            'deskripsi' => 'Deskripsi',
            'foto' => 'Foto',
        ]);

        $fotoBaru = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoBaru = Str::lower(Str::random(16)) . '.' . $file->extension();
            $file->move(public_path('uploads'), $fotoBaru);
        }

        $isi = [
            'nama' => $data['nama'],
            'kategori_id' => $data['kategori_id'],
            'kode_sku' => strtoupper($data['kode_sku']),
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ];

        if ($id) {
            $produk = Produk::findOrFail($id);
            if ($fotoBaru) {
                $this->hapusFoto($produk->foto);
                $isi['foto'] = $fotoBaru;
            }
            $produk->update($isi);
            return back()->with('success', 'Produk "' . $produk->nama . '" berhasil diperbarui.');
        }

        $isi['foto'] = $fotoBaru;
        $produk = Produk::create($isi);
        return back()->with('success', 'Produk "' . $produk->nama . '" berhasil ditambahkan.');
    }

    public function hapus(Request $request)
    {
        $produk = Produk::findOrFail((int) $request->input('id'));
        $nama = $produk->nama;
        $this->hapusFoto($produk->foto);
        $produk->delete();
        return redirect()->route('admin')->with('success', 'Produk "' . $nama . '" telah dihapus dari katalog.');
    }

    private function hapusFoto(?string $foto): void
    {
        if ($foto && preg_match('/^[a-z0-9]{16}\.(jpg|jpeg|png)$/', $foto)) {
            @unlink(public_path('uploads/' . $foto));
        }
    }
}
