@if ($produk->isEmpty())
  <div class="empty">Produk tidak ditemukan.</div>
@else
  <div class="grid">
    @foreach ($produk as $p)
      <article class="card prod" tabindex="0" data-detail="{{ json_encode($p->toDetail(), JSON_UNESCAPED_UNICODE) }}">
        <div class="thumb">{{ Fmt::foto($p) }}</div>
        <div class="pbody"><h3>{{ $p->nama }}</h3><div class="price">{{ Fmt::rupiah($p->harga) }}</div>{{ Fmt::badge((int) $p->stok) }}</div>
      </article>
    @endforeach
  </div>
@endif
