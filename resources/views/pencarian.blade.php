@extends('layouts.app')
@section('judul', 'Pencarian & Kategori')
@section('sub', 'Gunakan pencarian cepat dan filter kategori pakaian untuk menemukan produk dengan efisien.')

@section('isi')
<form class="searchbar" method="get" action="{{ route('pencarian') }}">
  {{ Fmt::icon('search') }}
  <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama produk, SKU, atau kategori baju..." autofocus>
  @if ($kid)<input type="hidden" name="kategori" value="{{ $kid }}">@endif
  <kbd>Enter</kbd>
</form>
<div class="chips">
  <a href="{{ route('pencarian', array_filter(['q' => $q])) }}" class="chip {{ $kid === 0 ? 'on' : '' }}">Semua Kategori</a>
  @foreach ($kategoriList as $k)
    <a href="{{ route('pencarian', array_filter(['q' => $q, 'kategori' => $k->id])) }}" class="chip {{ $k->id === $kid ? 'on' : '' }}">{{ $k->nama }}</a>
  @endforeach
</div>
<div class="toolbar">
  <h2 class="hasil">Hasil Pencarian Kategori: <span>{{ $namaKat }}</span>@if ($q !== '') &middot; &ldquo;{{ $q }}&rdquo;@endif</h2>
  <span class="muted">Ditemukan {{ $produk->count() }} item</span>
</div>
@include('partials.grid')
@endsection

@push('modal')
  @include('partials.modal-detail')
@endpush
