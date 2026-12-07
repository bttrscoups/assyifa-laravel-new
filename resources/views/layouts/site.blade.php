<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'PAUD/TK AS-SYIFA Kramat Jati')</title>
  <meta name="description" content="@yield('description', 'PAUD/TK AS-SYIFA Kramat Jati, Jakarta Timur. Bermain, belajar, dan bertumbuh bersama.')">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo-tk.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}">
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar" id="navbar">
    <div class="container nav-inner">
      <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('assets/logo-tk.png') }}" alt="Logo TK AS - SYIFA">
        <span>PAUD/TK <strong>AS-SYIFA</strong></span>
      </a>
      <button class="burger" id="burger" aria-label="Buka menu"><span></span><span></span><span></span></button>
      <nav class="menu" id="menu" aria-label="Menu utama">
        <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Beranda</a>

        <div class="has-sub">
          <a href="{{ route('home') }}#profil" class="nav-link">Profil</a>
          <button type="button" class="sub-toggle" aria-label="Tampilkan submenu Profil" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <ul class="submenu">
            <li><a href="{{ route('home') }}#sejarah">Sejarah</a></li>
            <li><a href="{{ route('home') }}#visimisi">Visi &amp; Misi</a></li>
          </ul>
        </div>

        <a href="{{ route('fasilitas') }}" @class(['is-active' => request()->routeIs('fasilitas')])>Fasilitas</a>

        <div class="has-sub">
          <a href="{{ route('home') }}#kelas" class="nav-link">Program</a>
          <button type="button" class="sub-toggle" aria-label="Tampilkan submenu Program" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <ul class="submenu">
            <li><a href="{{ route('home') }}#kelas">Kelas</a></li>
            <li><a href="{{ route('home') }}#metode">Metode Pembelajaran</a></li>
            <li><a href="{{ route('home') }}#guru">Guru</a></li>
          </ul>
        </div>

        <a href="{{ route('galeri') }}" @class(['is-active' => request()->routeIs('galeri', 'galeri.show')])>Galeri</a>
        <a href="{{ route('home') }}#kontak">Kontak Kami</a>

        {{-- Menuju form login admin; kalau sudah login otomatis diarahkan ke dashboard admin --}}
        <a href="{{ route('login') }}" class="btn btn-small btn-login">
          <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2.2" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M8 11V8a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
          Login Admin
        </a>
      </nav>
    </div>
  </header>

  @yield('content')

  <footer class="footer">
    <div class="container foot-inner">
      <div class="brand light"><img src="{{ asset('assets/logo-tk.png') }}" alt="Logo"><span>PAUD/TK <strong>As-Syifa</strong></span></div>
      <p>Bermain, Belajar, dan Bertumbuh Bersama</p>
      <small>&copy; <span id="year"></span> PAUD/TK AS-SYIFA Kramat Jati. Semua hak dilindungi.</small>
    </div>
  </footer>

  <!-- FLOATING BUTTONS -->
  <div class="floating-buttons">
    <button type="button" class="fab fab-top" id="backToTop" aria-label="Kembali ke atas">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M6 15l6-6 6 6"/></svg>
    </button>
    @php $waFloat = $kontak?->waUrl('Halo PAUD/TK As-Syifa, saya ingin bertanya informasi pendaftaran.'); @endphp
    {{-- Tombol selalu tampil. Bila nomor WhatsApp belum diisi admin, tombol mengarah ke bagian Kontak. --}}
    <a href="{{ $waFloat ?? route('home').'#kontak' }}"
       class="fab fab-wa" @if ($waFloat) target="_blank" rel="noopener" @endif aria-label="Chat WhatsApp">
      <span class="fab-label">Chat Kami</span>
      <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C8.87 3 3.04 8.78 3.04 15.9c0 2.28.6 4.5 1.74 6.46L3 29l6.83-1.78a13.1 13.1 0 0 0 6.2 1.57h.01c7.16 0 13-5.79 13-12.9A12.83 12.83 0 0 0 16.04 3Zm0 23.6h-.01a10.8 10.8 0 0 1-5.5-1.5l-.4-.24-4.05 1.05 1.08-3.92-.26-.41a10.62 10.62 0 0 1-1.65-5.68c0-5.93 4.86-10.76 10.8-10.76 2.88 0 5.59 1.12 7.63 3.15a10.65 10.65 0 0 1 3.16 7.6c0 5.93-4.85 10.76-10.8 10.76Zm5.93-8.06c-.32-.16-1.9-.93-2.2-1.04-.3-.11-.51-.16-.73.16-.22.32-.84 1.04-1.03 1.25-.19.22-.38.24-.7.08-.32-.16-1.35-.5-2.57-1.58-.95-.84-1.6-1.88-1.79-2.2-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.57.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.73-1.74-1-2.38-.26-.62-.53-.54-.73-.55h-.62c-.22 0-.57.08-.87.4-.3.32-1.14 1.1-1.14 2.67s1.17 3.1 1.33 3.31c.16.22 2.3 3.5 5.57 4.9.78.34 1.39.54 1.87.69.79.25 1.5.21 2.06.13.63-.09 1.9-.77 2.17-1.52.27-.75.27-1.39.19-1.52-.08-.13-.3-.21-.62-.37Z"/></svg>
    </a>
  </div>

  <script src="{{ asset('js/script.js') }}?v={{ @filemtime(public_path('js/script.js')) }}"></script>
  @stack('scripts')
</body>
</html>
