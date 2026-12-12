<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    public $timestamps = false;
    protected $fillable = ['kode', 'tanggal', 'pelanggan', 'total', 'status', 'user_id'];
    protected $casts = ['tanggal' => 'datetime'];

    public function items()
    {
        return $this->hasMany(TransaksiItem::class, 'transaksi_id');
    }
}
