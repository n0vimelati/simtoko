<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - SIMTOKO</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="login-body">
<div class="login">
  <section class="hero">
    <div class="brand"><span class="logo">{{ Fmt::icon('bag') }}</span><div><b>SIMTOKO</b><small>SISTEM TOKO BAJU</small></div></div>
    <div class="hero-t">
      <small>PENGELOLAAN TOKO TERPADU</small>
      <h1>Kelola produk pakaian lebih mudah.</h1>
      <p>Pantau katalog, stok, dan aktivitas toko dalam satu sistem yang sederhana dan rapi.</p>
    </div>
    <div class="hero-s"><i></i> Sistem operasional SIMTOKO</div>
  </section>
  <section class="login-card-wrap">
    <form class="login-card" method="post" action="{{ route('login.proses') }}" autocomplete="off">
      @csrf
      <div class="m-brand"><span class="logo">{{ Fmt::icon('bag') }}</span><div><b>SIMTOKO</b><small>SISTEM TOKO BAJU</small></div></div>
      <h2>Login</h2>
      <p class="muted">Masuk untuk mengelola produk dan operasional toko Anda.</p>
      @foreach ($errors->all() as $pesan)<div class="flash error">{{ $pesan }}</div>@endforeach
      <label>Username<input name="username" value="{{ old('username') }}" required placeholder="Masukkan username" autofocus></label>
      <label>Password
        <div class="pw"><input type="password" name="password" id="pw" required placeholder="Masukkan password"><button type="button" id="pw-t" aria-label="Tampilkan password">{{ Fmt::icon('eye') }}</button></div>
      </label>
      <button class="btn primary block">Masuk</button>
      <div style="margin-top: 14px; padding: 10px 12px; border-radius: 10px; background: #f4f9ff; border: 1px solid #dcebff; color: #334155; font-size: 12.5px; line-height: 1.5;">
        <div style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">Info Akun Login Awal</div>
        <div>Username: <b>admin</b> &nbsp;|&nbsp; Password: <b>admin123</b></div>
      </div>
      <small class="foot">Sistem Toko Baju &middot; SIMTOKO</small>
    </form>
  </section>
</div>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
