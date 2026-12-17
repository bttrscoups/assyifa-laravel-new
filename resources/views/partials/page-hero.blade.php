{{-- Judul halaman dalam: foto latar, jejak halaman, dan tab menuju halaman lain di kelompok yang sama.
     Parameter: judul, teks, latar (URL foto), grup ('profil' / 'program', opsional) --}}
@php
  $tab = match ($grup ?? null) {
    'profil' => \App\Support\MenuSitus::profil(),
    'program' => \App\Support\MenuSitus::program(),
    default => [],
  };
@endphp
<section class="banner">
  <img class="banner-foto" src="{{ $latar }}" alt="">
  <div class="container">
    <nav class="jejak" aria-label="Jejak halaman">
      <a href="{{ route('home') }}">Beranda</a>
      @if ($tab)<span aria-hidden="true">/</span><span>{{ ucfirst($grup) }}</span>@endif
      <span aria-hidden="true">/</span><span aria-current="page">{{ $judul }}</span>
    </nav>
    <h1>{{ $judul }}</h1>
    <p>{{ $teks }}</p>
  </div>
</section>
@if ($tab)
  <nav class="tab-halaman" aria-label="Halaman {{ ucfirst($grup) }}">
    <div class="container">
      @foreach ($tab as $rute => $label)
        <a href="{{ route($rute) }}" @class(['is-active' => request()->routeIs($rute)]) @if (request()->routeIs($rute)) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </div>
  </nav>
@endif
