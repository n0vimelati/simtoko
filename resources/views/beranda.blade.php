@extends('layouts.app')
@section('judul', 'Dashboard Ringkasan')
@section('sub', 'Selamat datang kembali! Berikut adalah ringkasan performa dan stok toko hari ini.')

@section('isi')
<section class="stats">
  <div class="card stat"><small>Jumlah Produk</small><div class="sv"><b>{{ $jumlah }}</b><span>Item</span></div><i class="si blue">{{ Fmt::icon('box') }}</i></div>
  <div class="card stat"><small>Stok Menipis / Habis</small><div class="sv"><b class="red">{{ $menipis }}</b><span>Butuh Restock</span></div><i class="si red">{{ Fmt::icon('alert') }}</i></div>
  <div class="card stat"><small>Penjualan Hari Ini</small><div class="sv"><b class="green">{{ Fmt::rupiah($hariIni) }}</b></div><i class="si green">{{ Fmt::icon('cart') }}</i></div>
</section>

<section class="two-col">
  <div class="card pad">
    <div class="ch"><h2>Transaksi Terbaru</h2><a href="{{ route('admin') }}#riwayat" class="link">Lihat Semua</a></div>
    <div class="tw"><table class="tbl">
      <thead><tr><th>Tanggal</th><th>Produk</th><th class="c">Qty</th><th class="r">Total</th></tr></thead>
      <tbody>
      @forelse ($transaksi as $t)
        <tr class="{{ $t->status === 'Batal' ? 'dim' : '' }}">
          <td>{{ $t->tanggal->format('H:i') }}<small class="sub">{{ Fmt::tgl($t->tanggal) }}</small></td>
          <td class="b">{{ $t->items->pluck('nama_produk')->implode(', ') ?: '-' }}</td>
          <td class="c">{{ $t->items->sum('qty') }}</td>
          <td class="r b">{{ Fmt::rupiah($t->total) }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="empty">Belum ada transaksi.</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>
  <div class="card pad">
    <div class="ch"><h2>Pantauan Stok Terendah</h2></div>
    <ul class="low">
      @foreach ($rendah as $p)
        <li><div><b>{{ $p->nama }}</b><small>Sisa: {{ $p->stok }} pcs</small></div>{{ Fmt::badge((int) $p->stok) }}</li>
      @endforeach
    </ul>
  </div>
</section>
@endsection
