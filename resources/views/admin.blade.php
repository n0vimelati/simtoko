@extends('layouts.app')
@section('judul', 'Panel Admin SIMTOKO')
@section('sub', 'Kelola data produk, stok, dan pantau riwayat penjualan toko.')
@section('aksi')
  <button type="button" class="btn primary" data-add>{{ Fmt::icon('plus') }} Tambah Produk</button>
@endsection

@section('isi')
<div class="tabs" id="admin-tabs">
  <button type="button" class="on" data-tab="produk">Kelola Produk</button>
  <button type="button" class="on" data-tab="riwayat">Riwayat Penjualan</button>
</div>

<section class="card pad tabpane" id="tab-produk">
  <div class="ch">
    <div>
      <h2>Kelola Produk Pakaian</h2>
      <p class="muted">Tambah, ubah, atau hapus produk di katalog toko.</p>
    </div>
  </div>
  <div class="tw">
    <table class="tbl">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th class="c">Stok</th>
          <th class="c">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($produk as $i => $p)
          @php
            $editPayload = json_encode($p->toEdit(), JSON_UNESCAPED_UNICODE);
            $hapusPayload = json_encode(['id' => $p->id, 'nama' => $p->nama], JSON_UNESCAPED_UNICODE);
          @endphp
          <tr>
            <td>{{ $i + 1 }}</td>
            <td class="b">{{ $p->nama }}<small class="sub">{{ $p->kode_sku }}</small></td>
            <td>{{ $p->kategori->nama }}</td>
            <td class="blue b">{{ Fmt::rupiah($p->harga) }}</td>
            <td class="c">{{ $p->stok }} {{ Fmt::badge((int) $p->stok) }}</td>
            <td class="c act">
              <button type="button" class="ib blue" title="Edit" data-edit="{{ $editPayload }}">{{ Fmt::icon('edit') }}</button>
              <button type="button" class="ib red" title="Hapus" data-hapus="{{ $hapusPayload }}">{{ Fmt::icon('trash') }}</button>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="empty">Belum ada produk. Klik "Tambah Produk".</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<section class="card pad tabpane" id="tab-riwayat">
  <div class="ch" id="riwayat">
    <div>
      <h2>Riwayat Aktivitas Penjualan</h2>
      <p class="muted">Catat penjualan baru, stok akan berkurang otomatis.</p>
    </div>
    <button type="button" class="btn primary" id="btn-trx">{{ Fmt::icon('cart') }} Catat Penjualan</button>
  </div>
  <div class="tw">
    <table class="tbl">
      <thead>
        <tr>
          <th>ID Transaksi</th>
          <th>Tanggal</th>
          <th>Pelanggan</th>
          <th class="r">Total Bayar</th>
          <th>Status</th>
          <th class="c">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($transaksi as $t)
          @php
            $detail = [
                'id' => $t->id,
                'kode' => $t->kode,
                'tanggal' => Fmt::tgl($t->tanggal) . ' ' . $t->tanggal->format('H:i'),
                'pelanggan' => $t->pelanggan,
                'total' => Fmt::rupiah($t->total),
                'status' => $t->status,
                'items' => $t->items->map(fn ($i) => [
                    'nama' => $i->nama_produk,
                    'qty' => (int) $i->qty,
                    'harga' => Fmt::rupiah($i->harga),
                ])->values()->all(),
            ];
            $detailJson = json_encode($detail, JSON_UNESCAPED_UNICODE);
            $statusBadge = $t->status === 'Lunas' ? 'green' : 'red';
          @endphp
          <tr class="{{ $t->status === 'Batal' ? 'dim' : '' }}">
            <td class="blue b">{{ $t->kode }}</td>
            <td>{{ Fmt::tgl($t->tanggal) }}</td>
            <td>{{ $t->pelanggan }}</td>
            <td class="r b">{{ Fmt::rupiah($t->total) }}</td>
            <td>{{ Fmt::badgeTeks($t->status, $statusBadge) }}</td>
            <td class="c act">
              <button type="button" class="ib blue" title="Detail" data-trx="{{ $detailJson }}">{{ Fmt::icon('eye') }}</button>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="empty">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection

@push('modal')
  @include('partials.modal-produk')
  @include('partials.modal-hapus')

  <div class="modal" id="m-trx" hidden>
    <form class="dialog wide" method="post" action="{{ route('transaksi.simpan') }}" id="f-trx">
      @csrf
      <div class="mh">
        <h2>Catat Penjualan</h2>
        <button type="button" class="x" data-close>{{ Fmt::icon('x') }}</button>
      </div>
      <div class="mb">
        <label>Nama Pelanggan<input name="pelanggan" maxlength="100" placeholder="Kosongkan jika umum"></label>
        <div id="rows"></div>
        <button type="button" class="btn sm ghost" id="add-row">{{ Fmt::icon('plus') }} Tambah Barang</button>
        <div class="total">Total: <b id="t-total">Rp 0</b></div>
      </div>
      <div class="mf">
        <button type="button" class="btn ghost" data-close>Batal</button>
        <button class="btn primary">Simpan Penjualan</button>
      </div>
    </form>
  </div>

  <div class="modal" id="m-trx-d" hidden>
    <form class="dialog" method="post" action="{{ route('transaksi.batal') }}">
      @csrf
      <input type="hidden" name="id" id="td-id">
      <div class="mh">
        <h2>Detail Transaksi</h2>
        <button type="button" class="x" data-close>{{ Fmt::icon('x') }}</button>
      </div>
      <div class="mb">
        <div class="dmeta">
          <div><small>ID TRANSAKSI</small><b id="td-kode"></b></div>
          <div><small>TANGGAL</small><b id="td-tgl"></b></div>
        </div>
        <div class="dmeta">
          <div><small>PELANGGAN</small><b id="td-pel"></b></div>
          <div><small>STATUS</small><b id="td-status"></b></div>
        </div>
        <table class="tbl">
          <thead>
            <tr><th>Barang</th><th class="c">Qty</th><th class="r">Harga</th></tr>
          </thead>
          <tbody id="td-items"></tbody>
        </table>
        <div class="total">Total Bayar: <b id="td-total"></b></div>
      </div>
      <div class="mf">
        <button type="button" class="btn ghost" data-close>Tutup</button>
        <button class="btn danger" id="td-batal" onclick="return confirm('Batalkan transaksi ini? Stok barang akan dikembalikan.')">Batalkan Transaksi</button>
      </div>
    </form>
  </div>

  @php
    $simtokoPayload = json_encode(['produk' => $pilihan], JSON_UNESCAPED_UNICODE);
  @endphp
  <div id="simtoko-data" data-simtoko="{{ $simtokoPayload }}" hidden></div>
  <script>
    window.SIMTOKO = JSON.parse(document.getElementById('simtoko-data').dataset.simtoko || '{"produk":[]}');
  </script>
@endpush