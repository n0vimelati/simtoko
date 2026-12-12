@extends('layouts.app')
@section('judul', 'Katalog Produk')
@section('sub', 'Kelola seluruh produk pakaian toko Anda, termasuk harga, foto, dan status.')
@section('aksi')
  <button type="button" class="btn primary" data-add>{{ Fmt::icon('plus') }} Tambah Produk</button>
@endsection

@section('isi')
<div class="toolbar">
  <span class="muted">Menampilkan {{ $produk->count() }} produk pakaian</span>
  <form method="get" action="{{ route('katalog') }}" class="sort"><label>Urutkan:
    <select name="urut" onchange="this.form.submit()">
      @foreach ($sorts as $k => $s)<option value="{{ $k }}" {{ $k === $urut ? 'selected' : '' }}>{{ $s[0] }}</option>@endforeach
    </select></label></form>
</div>
@include('partials.grid')
@endsection

@push('modal')
  @include('partials.modal-detail')
  @include('partials.modal-produk', ['kategoriList' => \App\Models\Kategori::orderBy('id')->get()])
@endpush
