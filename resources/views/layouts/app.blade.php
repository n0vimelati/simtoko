<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul') - SIMTOKO</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
@php
    $user = auth()->user();
    $nav = [
        ['beranda', 'Beranda', 'home', 'beranda'],
        ['katalog', 'Katalog Produk', 'book', 'katalog'],
        ['pencarian', 'Pencarian & Kategori', 'search', 'pencarian'],
        ['stok', 'Informasi Stok', 'box', 'stok'],
        ['admin', 'Admin', 'user', 'admin'],
    ];
    $mobile = [
        ['beranda', 'Beranda', 'home', ['beranda']],
        ['katalog', 'Katalog', 'book', ['katalog', 'pencarian']],
        ['stok', 'Stok', 'box', ['stok']],
        ['admin', 'Admin', 'user', ['admin']],
    ];
@endphp
<div class="app">
  <aside class="sidebar">
    <div class="brand"><span class="logo">{{ Fmt::icon('bag') }}</span><div><b>SIMTOKO</b><small>SISTEM TOKO BAJU</small></div></div>
    <nav>
      @foreach ($nav as [$rute, $label, $ikon])
        <a href="{{ route($rute) }}" class="{{ request()->routeIs($rute) ? 'on' : '' }}">{{ Fmt::icon($ikon) }}<span>{{ $label }}</span></a>
      @endforeach
    </nav>
    <div class="side-user">
      <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
      <div>
        <b>{{ $user->role }}</b>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="linklike">Keluar</button></form>
      </div>
    </div>
  </aside>

  <div class="main">
    <header class="mobile-bar">
      <span class="logo">{{ Fmt::icon('bag') }}</span>
      <div><b>SIMTOKO</b><small>{{ $user->name }}</small></div>
      <form method="post" action="{{ route('logout') }}">@csrf<button class="mb-out" title="Keluar">{{ Fmt::icon('logout') }}</button></form>
    </header>
    <header class="topbar">
      <div class="tt"><h1>@yield('judul')</h1><p>@yield('sub')</p></div>
      <div class="ta">
        @yield('aksi')
        <span class="date">{{ Fmt::icon('cal') }} Hari ini, {{ Fmt::hariIni() }}</span>
      </div>
    </header>
    <main class="content">
      @if (session('success'))<div class="flash success" data-autohide>{{ session('success') }}</div>@endif
      @if (session('error'))<div class="flash error" data-autohide>{{ session('error') }}</div>@endif
      @foreach ($errors->all() as $pesan)<div class="flash error">{{ $pesan }}</div>@endforeach

      @yield('isi')
    </main>
  </div>
  <nav class="bottomnav">
    @foreach ($mobile as [$rute, $label, $ikon, $aktif])
      <a href="{{ route($rute) }}" class="{{ request()->routeIs(...$aktif) ? 'on' : '' }}">{{ Fmt::icon($ikon) }}<span>{{ $label }}</span></a>
    @endforeach
  </nav>
</div>
@stack('modal')
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
