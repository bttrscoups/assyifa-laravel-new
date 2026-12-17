<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin') | PAUD/TK AS-SYIFA</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo-tk.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-panel.css') }}?v={{ @filemtime(public_path('css/admin-panel.css')) }}">
</head>
<body class="admin-body">
  <div class="shell">
    <aside class="sidebar" id="sidebar">
      <a href="{{ route('admin.profil.index') }}" class="side-brand">
        <span class="logo"><img src="{{ asset('assets/logo-tk.png') }}" alt="Logo"></span>
        <span>Admin AS-SYIFA</span>
      </a>

      <nav class="side-menu" aria-label="Menu pengelolaan">
        <a href="{{ route('admin.profil.index') }}" @class(['is-active' => request()->routeIs('admin.profil.*')])>Profil Sekolah</a>
        <a href="{{ route('admin.fasilitas.index') }}" @class(['is-active' => request()->routeIs('admin.fasilitas.*')])>Fasilitas</a>
        <a href="{{ route('admin.program.index') }}" @class(['is-active' => request()->routeIs('admin.program.*', 'admin.pengajar.*')])>Program Sekolah</a>
        <a href="{{ route('admin.eskul.index') }}" @class(['is-active' => request()->routeIs('admin.eskul.*')])>Ekstrakurikuler</a>
        <a href="{{ route('admin.kegiatan.index') }}" @class(['is-active' => request()->routeIs('admin.kegiatan.*')])>Galeri Kegiatan</a>
        <a href="{{ route('admin.kontak.index') }}" @class(['is-active' => request()->routeIs('admin.kontak.*')])>Kontak dan Lokasi</a>
        <button type="button" data-akun-open aria-haspopup="dialog" aria-controls="akunModal">Akun Saya</button>
      </nav>

      <div class="side-spacer"></div>
      <a href="{{ route('home') }}" target="_blank" class="side-site">Lihat Website &#8599;</a>

      {{-- Use case: Logout (dengan pesan konfirmasi) --}}
      <form method="POST" action="{{ route('logout') }}"
            data-confirm data-confirm-tone="danger"
            data-confirm-title="Konfirmasi logout"
            data-confirm-message="Apakah Anda yakin ingin keluar?">
        @csrf
        <button type="submit" class="side-logout">Logout</button>
      </form>
    </aside>

    <div class="main">
      <header class="topbar">
        <button type="button" class="burger" id="burger" aria-label="Buka menu">&#9776;</button>
        <h1>@yield('heading', 'Admin')</h1>
        <span class="who">Admin (Sekretaris Sekolah)</span>
      </header>

      <main class="content">
        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
          <div class="alert alert-error">Data belum bisa disimpan. Periksa kembali isian pada form.</div>
        @endif
        @yield('content')
      </main>
    </div>
  </div>
  {{-- Use case: Mengelola Akun Admin (popup layar penuh, bisa dibuka dari semua halaman admin) --}}
  @include('admin.partials.akun')

  <script src="{{ asset('js/admin.js') }}?v={{ @filemtime(public_path('js/admin.js')) }}"></script>
</body>
</html>
