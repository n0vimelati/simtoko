@extends('layouts.app')
@section('judul', 'Informasi Stok')
@section('sub', 'Pantau ketersediaan seluruh produk. Produk dengan stok paling sedikit ditampilkan paling atas.')

@section('isi')
<div class="card pad">
  <div class="ch"><h2>Manajemen Informasi Stok</h2></div>
  <div class="tw"><table class="tbl zebra">
    <thead><tr><th>No</th><th>Nama Produk Pakaian</th><th>Kategori</th><th class="c">Sisa Stok</th><th>Status Stok</th><th class="c">Aksi</th></tr></thead>
    <tbody>
    @foreach ($produk as $i => $p)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td class="b">{{ $p->nama }}<small class="sub">{{ $p->kode_sku }}</small></td>
        <td>{{ $p->kategori->nama }}</td>
        <td class="c b">{{ $p->stok }} pcs</td>
        <td>{{ Fmt::badge((int) $p->stok) }}</td>
        <td class="c"><button type="button" class="btn sm ghost" data-restock="{{ json_encode(['id' => $p->id, 'nama' => $p->nama], JSON_UNESCAPED_UNICODE) }}">+ Restock</button></td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
  <div class="legend"><b>Keterangan Status:</b>
    <span class="badge green"><i></i>Tersedia (&gt; {{ Fmt::BATAS_MENIPIS }})</span>
    <span class="badge yellow"><i></i>Menipis (1&ndash;{{ Fmt::BATAS_MENIPIS }})</span>
    <span class="badge red"><i></i>Habis (0)</span>
  </div>
</div>
@endsection

@push('modal')
<div class="modal" id="m-restock" hidden>
  <form class="dialog sm" method="post" action="{{ route('stok.tambah') }}">
    @csrf
    <input type="hidden" name="id" id="r-id">
    <div class="mh"><h2>Tambah Stok</h2><button type="button" class="x" data-close>{{ Fmt::icon('x') }}</button></div>
    <div class="mb">
      <p class="muted" id="r-nama"></p>
      <label>Jumlah barang masuk<input type="number" name="jumlah" min="1" max="100000" required placeholder="10" id="r-jumlah"></label>
    </div>
    <div class="mf"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn primary">Tambah</button></div>
  </form>
</div>
@endpush
