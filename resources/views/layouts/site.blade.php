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
  @php
    $menuProfil = \App\Support\MenuSitus::profil();
    $menuProgram = \App\Support\MenuSitus::program();
    $igUrl = $kontak?->instagramUrl();
    $telAtas = $kontak?->teleponUrl();
  @endphp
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
          <a href="{{ route('profil') }}" @class(['nav-link', 'is-active' => request()->routeIs('profil', 'profil.*')])>Profil</a>
          <button type="button" class="sub-toggle" aria-label="Tampilkan submenu Profil" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <ul class="submenu">
            @foreach ($menuProfil as $rute => $label)
              <li><a href="{{ route($rute) }}" @class(['is-active' => request()->routeIs($rute)])>{{ $label }}</a></li>
            @endforeach
          </ul>
        </div>

        <a href="{{ route('fasilitas') }}" @class(['is-active' => request()->routeIs('fasilitas')])>Fasilitas</a>

        <div class="has-sub">
          <a href="{{ route('program.kelas') }}" @class(['nav-link', 'is-active' => request()->routeIs('program.*')])>Program</a>
          <button type="button" class="sub-toggle" aria-label="Tampilkan submenu Program" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <ul class="submenu">
            @foreach ($menuProgram as $rute => $label)
              <li><a href="{{ route($rute) }}" @class(['is-active' => request()->routeIs($rute)])>{{ $label }}</a></li>
            @endforeach
          </ul>
        </div>

        <a href="{{ route('galeri') }}" @class(['is-active' => request()->routeIs('galeri', 'galeri.show')])>Galeri</a>
        <a href="{{ route('kontak') }}" @class(['is-active' => request()->routeIs('kontak')])>Kontak Kami</a>
      </nav>
    </div>
  </header>

  @yield('content')

  @php $waFloat = $kontak?->waUrl('Halo PAUD/TK As-Syifa, saya ingin bertanya informasi pendaftaran.'); @endphp

  @unless (request()->routeIs('kontak'))
    <section class="ajakan">
      <div class="container ajakan-inner">
        <div>
          <h2>Ingin mendaftarkan si kecil?</h2>
          <p>Tanyakan informasi pendaftaran kepada kami, atau datang langsung ke sekolah.</p>
        </div>
        <div class="aksi">
          @if ($waFloat)<a href="{{ $waFloat }}" class="btn btn-emas" target="_blank" rel="noopener">Tanya lewat WhatsApp</a>@endif
          <a href="{{ route('kontak') }}" class="btn btn-garis">Lokasi &amp; Kontak</a>
        </div>
      </div>
    </section>
  @endunless

  <footer class="footer footer-lebar">
    <div class="container footer-grid">
      <div>
        <div class="brand light"><img src="{{ asset('assets/logo-tk.png') }}" alt="Logo"><span>PAUD/TK <strong>AS-SYIFA</strong></span></div>
        <p>Bermain, Belajar, dan Bertumbuh Bersama</p>
      </div>
      <nav aria-label="Menu Profil">
        <h3>Profil</h3>
        @foreach ($menuProfil as $rute => $label)<a href="{{ route($rute) }}">{{ $label }}</a>@endforeach
        <a href="{{ route('fasilitas') }}">Fasilitas</a>
      </nav>
      <nav aria-label="Menu Program">
        <h3>Program</h3>
        @foreach ($menuProgram as $rute => $label)<a href="{{ route($rute) }}">{{ $label }}</a>@endforeach
        <a href="{{ route('galeri') }}">Galeri</a>
      </nav>
      <div>
        <h3>Kontak</h3>
        @if (filled($kontak?->alamat))<p>{{ $kontak->alamat }}</p>@endif
        @if (filled($kontak?->jam_operasional))<p>Jam operasional: {{ $kontak->jam_operasional }}</p>@endif
        @if ($telAtas)<a href="{{ $telAtas }}">{{ $kontak->telepon }}</a>@endif
        @if (filled($kontak?->email))<a href="mailto:{{ $kontak->email }}">{{ $kontak->email }}</a>@endif
      </div>
    </div>
    <div class="container footer-bawah">
      <small>&copy; <span id="year"></span> PAUD/TK AS-SYIFA Kramat Jati. Semua hak dilindungi.</small>
    </div>
  </footer>

  <!-- FLOATING BUTTONS -->
  <div class="floating-buttons">
    <button type="button" class="fab fab-top" id="backToTop" aria-label="Kembali ke atas">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M6 15l6-6 6 6"/></svg>
    </button>
    {{-- Tombol selalu tampil. Bila nomor WhatsApp belum diisi admin, tombol mengarah ke halaman Kontak. --}}
    <a href="{{ $waFloat ?? route('kontak') }}"
       class="fab fab-wa" @if ($waFloat) target="_blank" rel="noopener" @endif aria-label="Chat WhatsApp">
      <span class="fab-label">Chat Kami</span>
      <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C8.87 3 3.04 8.78 3.04 15.9c0 2.28.6 4.5 1.74 6.46L3 29l6.83-1.78a13.1 13.1 0 0 0 6.2 1.57h.01c7.16 0 13-5.79 13-12.9A12.83 12.83 0 0 0 16.04 3Zm0 23.6h-.01a10.8 10.8 0 0 1-5.5-1.5l-.4-.24-4.05 1.05 1.08-3.92-.26-.41a10.62 10.62 0 0 1-1.65-5.68c0-5.93 4.86-10.76 10.8-10.76 2.88 0 5.59 1.12 7.63 3.15a10.65 10.65 0 0 1 3.16 7.6c0 5.93-4.85 10.76-10.8 10.76Zm5.93-8.06c-.32-.16-1.9-.93-2.2-1.04-.3-.11-.51-.16-.73.16-.22.32-.84 1.04-1.03 1.25-.19.22-.38.24-.7.08-.32-.16-1.35-.5-2.57-1.58-.95-.84-1.6-1.88-1.79-2.2-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.57.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.73-1.74-1-2.38-.26-.62-.53-.54-.73-.55h-.62c-.22 0-.57.08-.87.4-.3.32-1.14 1.1-1.14 2.67s1.17 3.1 1.33 3.31c.16.22 2.3 3.5 5.57 4.9.78.34 1.39.54 1.87.69.79.25 1.5.21 2.06.13.63-.09 1.9-.77 2.17-1.52.27-.75.27-1.39.19-1.52-.08-.13-.3-.21-.62-.37Z"/></svg>
    </a>
  </div>

  <script src="{{ asset('js/script.js') }}?v={{ @filemtime(public_path('js/script.js')) }}"></script>
  @stack('scripts')
</body>
</html>
