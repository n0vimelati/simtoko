<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $fillable = ['kode_sku', 'nama', 'kategori_id', 'harga', 'stok', 'deskripsi', 'foto'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /** Data ringkas untuk modal detail (dibaca JavaScript). */
    public function toDetail(): array
    {
        [$teks, $warna] = Fmt::status((int) $this->stok);
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'kategori' => $this->kategori->nama ?? '',
            'harga_fmt' => Fmt::rupiah($this->harga),
            'stok' => (int) $this->stok,
            'sku' => $this->kode_sku,
            'deskripsi' => $this->deskripsi ?? '',
            'status' => $teks,
            'warna' => $warna,
            'foto' => ($this->foto && is_file(public_path('uploads/' . $this->foto))) ? asset('uploads/' . $this->foto) : '',
        ];
    }

    /** Data untuk form edit. */
    public function toEdit(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'kategori_id' => (int) $this->kategori_id,
            'sku' => $this->kode_sku,
            'harga' => (int) $this->harga,
            'stok' => (int) $this->stok,
            'deskripsi' => $this->deskripsi ?? '',
        ];
    }
}
