@extends('layouts.site')

@section('title', $kegiatan->judul.' | Galeri PAUD/TK AS-SYIFA')
@section('description', \Illuminate\Support\Str::limit(strip_tags($kegiatan->deskripsi ?? 'Kegiatan PAUD/TK AS-SYIFA Kramat Jati.'), 150))

@section('content')
  <section class="page-hero compact">
    <div class="container">
      <a href="{{ route('galeri') }}" class="back-link">&larr; Kembali ke Galeri</a>
    </div>
  </section>

  <section class="section article-section">
    <div class="container article">
      <span class="news-date static">{{ $kegiatan->tanggalIndo() }}</span>
      <h1>{{ $kegiatan->judul }}</h1>
      @if ($kegiatan->lokasi)
        <p class="article-loc">📍 {{ $kegiatan->lokasi }}</p>
      @endif

      @if ($kegiatan->fotoUrl())
        <img class="article-photo" src="{{ $kegiatan->fotoUrl() }}" alt="{{ $kegiatan->judul }}">
      @endif

      @if ($kegiatan->deskripsi)
        <div class="article-text">{!! nl2br(e($kegiatan->deskripsi)) !!}</div>
      @endif
    </div>

    @if ($lainnya->isNotEmpty())
      <div class="container news-all">
        <h2 class="news-title">Kegiatan lainnya</h2>
        <div class="news-grid">
          @foreach ($lainnya as $item)
            @include('partials.berita-card', ['item' => $item])
          @endforeach
        </div>
      </div>
    @endif
  </section>
@endsection
