<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiItem extends Model
{
    protected $table = 'transaksi_item';
    public $timestamps = false;
    protected $fillable = ['transaksi_id', 'produk_id', 'nama_produk', 'qty', 'harga'];
}
