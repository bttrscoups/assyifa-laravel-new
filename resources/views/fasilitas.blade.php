@extends('layouts.site')

@section('title', 'Fasilitas | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Foto-foto fasilitas PAUD/TK AS-SYIFA Kramat Jati: area bermain, perosotan, ayunan, dan lingkungan sekolah.')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Fasilitas</span>
      <h1>Tempat bermain dan belajar yang nyaman</h1>
      <p>Sekilas lingkungan PAUD/TK AS-SYIFA. Klik foto untuk melihatnya lebih besar.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="fas-grid">
        @foreach ($fasilitas as $f)
          @if ($f['foto'])
            @php $caption = $f['judul'].(filled($f['deskripsi']) ? ' — '.$f['deskripsi'] : ''); @endphp
            <figure class="fas-item {{ $f['bentuk'] }}" data-lightbox data-full="{{ $f['foto'] }}" data-caption="{{ $caption }}" tabindex="0" role="button" aria-label="Perbesar foto: {{ $f['judul'] }}">
              <img src="{{ $f['foto'] }}" alt="{{ $f['judul'] }}" loading="lazy" draggable="false">
              <figcaption>{{ $f['judul'] }}</figcaption>
            </figure>
          @else
            <figure class="fas-item fas-noimg">
              <span class="fas-emoji" aria-hidden="true">🏫</span>
              <figcaption>{{ $f['judul'] }}@if (filled($f['deskripsi']))<small>{{ $f['deskripsi'] }}</small>@endif</figcaption>
            </figure>
          @endif
        @endforeach
      </div>

      <div class="page-cta">
        <p>Ingin melihat langsung? Kunjungi kami di Kramat Jati.</p>
        <a href="{{ route('home') }}#kontak" class="btn">Lokasi &amp; Kontak</a>
      </div>
    </div>
  </section>

  <div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup">&times;</button>
    <figure>
      <img src="" alt="" id="lightboxImg">
      <figcaption id="lightboxCap"></figcaption>
    </figure>
  </div>
@endsection
