@php
    // Jika simpan gagal validasi, form dibuka lagi dengan isian sebelumnya
    $old = null;
    if ($errors->any() && old('_form') === 'produk') {
        $old = [
            'id' => old('id'), 'nama' => old('nama'), 'kategori_id' => old('kategori_id'), 'sku' => old('kode_sku'),
            'harga' => old('harga'), 'stok' => old('stok'), 'deskripsi' => old('deskripsi'),
        ];
    }
@endphp
<script>window.SIMTOKO_OLD = {!! json_encode($old, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!};</script>
<div class="modal" id="m-produk" hidden>
  <form class="dialog" method="post" action="{{ route('produk.simpan') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="_form" value="produk">
    <input type="hidden" name="id" id="f-id" value="">
    <div class="mh"><h2 id="f-judul">Tambah Produk Baru</h2><button type="button" class="x" data-close>{{ Fmt::icon('x') }}</button></div>
    <div class="mb">
      <label>Nama Produk Pakaian<input name="nama" id="f-nama" required maxlength="120" placeholder="Contoh: College Letter Knit Sweater"></label>
      <div class="two">
        <label>Kategori<select name="kategori_id" id="f-kat" required>
          @foreach ($kategoriList as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
        </select></label>
        <label>Kode SKU<input name="kode_sku" id="f-sku" required maxlength="40" placeholder="SKU-SWT-001"></label>
      </div>
      <div class="two">
        <label>Harga Jual (Rp)<div class="pre"><span>Rp</span><input type="number" name="harga" id="f-harga" required min="0" step="500" placeholder="159000"></div></label>
        <label><span id="f-stok-lbl">Jumlah Stok Awal</span><input type="number" name="stok" id="f-stok" required min="0" placeholder="24"></label>
      </div>
      <label>Deskripsi Pakaian<textarea name="deskripsi" id="f-desk" rows="3" placeholder="Bahan, ukuran, dan keterangan lain"></textarea></label>
      <label>Foto Produk
        <div class="drop" id="drop">
          <input type="file" name="foto" id="f-foto" accept="image/png,image/jpeg">
          <div class="drop-in">{{ Fmt::icon('img') }}<b>Klik atau seret file gambar ke sini</b><small>Format PNG, JPG, maks 2MB</small></div>
          <img id="f-prev" alt="" hidden>
        </div>
      </label>
    </div>
    <div class="mf"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn primary">Simpan</button></div>
  </form>
</div>
