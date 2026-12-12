<div class="modal" id="m-hapus" hidden>
  <form class="dialog sm" method="post" action="{{ route('produk.hapus') }}">
    @csrf
    <input type="hidden" name="id" id="h-id">
    <div class="confirm">
      <span class="warn">{{ Fmt::icon('alert') }}</span>
      <div><h2>Hapus Produk?</h2><p>Apakah Anda yakin ingin menghapus produk <b id="h-nama"></b>? Tindakan ini tidak dapat dibatalkan dan produk akan terhapus dari katalog selamanya.</p></div>
      <button type="button" class="x" data-close>{{ Fmt::icon('x') }}</button>
    </div>
    <div class="mf"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn danger">Hapus</button></div>
  </form>
</div>
