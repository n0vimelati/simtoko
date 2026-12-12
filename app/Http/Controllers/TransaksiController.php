<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function simpan(Request $request)
    {
        $pelanggan = trim((string) $request->input('pelanggan', '')) ?: 'Umum';
        $pelanggan = mb_substr($pelanggan, 0, 100);

        $ids = (array) $request->input('produk_id', []);
        $qtys = (array) $request->input('qty', []);

        // gabungkan baris dengan produk yang sama
        $keranjang = [];
        foreach ($ids as $i => $pid) {
            $pid = (int) $pid;
            $q = (int) ($qtys[$i] ?? 0);
            if ($pid > 0 && $q > 0) {
                $keranjang[$pid] = ($keranjang[$pid] ?? 0) + $q;
            }
        }
        if (!$keranjang) {
            return redirect()->route('admin')->with('error', 'Pilih minimal satu barang dengan jumlah minimal 1.');
        }
        ksort($keranjang);

        try {
            $total = DB::transaction(function () use ($keranjang, $pelanggan, $request) {
                $baris = [];
                $total = 0;
                foreach ($keranjang as $pid => $q) {
                    $p = Produk::lockForUpdate()->find($pid);
                    if (!$p) {
                        throw new \RuntimeException('Ada produk yang sudah tidak tersedia.');
                    }
                    if ($p->stok < $q) {
                        throw new \RuntimeException('Stok "' . $p->nama . '" tidak cukup (sisa ' . $p->stok . ').');
                    }
                    $baris[] = [$p, $q];
                    $total += $p->harga * $q;
                }

                $trx = Transaksi::create([
                    'kode' => '',
                    'tanggal' => now(),
                    'pelanggan' => $pelanggan,
                    'total' => $total,
                    'status' => 'Lunas',
                    'user_id' => $request->user()->id,
                ]);
                $trx->update(['kode' => sprintf('TRX-%s-%04d', now()->format('ymd'), $trx->id)]);

                foreach ($baris as [$p, $q]) {
                    $trx->items()->create([
                        'produk_id' => $p->id,
                        'nama_produk' => $p->nama,
                        'qty' => $q,
                        'harga' => $p->harga,
                    ]);
                    $p->decrement('stok', $q);
                }
                return $total;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('admin')->with('error', $e->getMessage());
        }

        return redirect()->route('admin')->with('success', 'Penjualan berhasil dicatat. Total ' . \App\Support\Fmt::rupiah($total) . '.');
    }

    public function batal(Request $request)
    {
        $id = (int) $request->input('id');
        try {
            DB::transaction(function () use ($id) {
                $t = Transaksi::with('items')->lockForUpdate()->findOrFail($id);
                if ($t->status === 'Batal') {
                    throw new \RuntimeException('Transaksi sudah dibatalkan sebelumnya.');
                }
                foreach ($t->items as $it) {
                    if ($it->produk_id) {
                        Produk::where('id', $it->produk_id)->increment('stok', $it->qty);
                    }
                }
                $t->update(['status' => 'Batal']);
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('admin')->with('error', $e->getMessage());
        }

        return redirect()->route('admin')->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
    }
}
