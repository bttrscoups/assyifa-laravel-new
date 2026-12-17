@extends('layouts.site')

@section('title', 'Fasilitas | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Foto-foto fasilitas PAUD/TK AS-SYIFA Kramat Jati: area bermain, perosotan, ayunan, dan lingkungan sekolah.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Fasilitas', 'teks' => 'Lingkungan bermain dan belajar PAUD/TK AS-SYIFA. Klik foto untuk memperbesar.', 'latar' => $foto['slide3']])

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
