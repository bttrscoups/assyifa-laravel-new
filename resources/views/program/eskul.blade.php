@extends('layouts.site')

@section('title', 'Ekstrakurikuler | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Kegiatan ekstrakurikuler PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Ekstrakurikuler', 'teks' => 'Kegiatan tambahan untuk mengembangkan minat dan bakat anak.', 'latar' => $foto['slide3'], 'grup' => 'program'])
  @include('partials.gaya-konten')

  <section class="section">
    <div class="container">
      <div class="konten-judul reveal">
        <h2>Temukan minat dan bakat si kecil</h2>
        <p>Pilihan kegiatan di luar jam belajar untuk menambah pengalaman dan rasa percaya diri anak.</p>
      </div>
      <div class="eskul-grid">
        @forelse ($eskul as $e)
          <article class="eskul-kartu reveal">
            <div class="eskul-gambar">
              @if ($e->fotoUrl())
                <img src="{{ $e->fotoUrl() }}" alt="Kegiatan {{ $e->nama_eskul }}" loading="lazy">
              @else
                <svg viewBox="0 0 48 48" aria-hidden="true">
                  @switch($e->ikon)
                    @case('bahasa')<path d="M6 9h24a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H17l-7 6v-6H6a3 3 0 0 1-3-3V12a3 3 0 0 1 3-3zM13 23l5-10 5 10M15 20h6M38 19h4a3 3 0 0 1 3 3v11a3 3 0 0 1-3 3h-2v5l-6-5H24a3 3 0 0 1-3-3"/>@break
                    @case('sempoa')<rect x="5" y="6" width="38" height="36" rx="4"/><path d="M5 18h38M5 30h38"/><circle cx="14" cy="12" r="3.200"/><circle cx="22" cy="12" r="3.200"/><circle cx="35" cy="12" r="3.200"/><circle cx="13" cy="24" r="3.200"/><circle cx="27" cy="24" r="3.200"/><circle cx="35" cy="24" r="3.200"/><circle cx="13" cy="36" r="3.200"/><circle cx="21" cy="36" r="3.200"/><circle cx="29" cy="36" r="3.200"/>@break
                    @case('lukis')<path d="M24 5C13 5 4 13 4 24s9 19 19 19c3 0 4-2 3.500-4.500-.8-3.500 1-6 4.500-6h5c5 0 8-3.500 8-9C44 12.500 35 5 24 5z"/><circle cx="14" cy="22" r="3"/><circle cx="20" cy="13.500" r="3"/><circle cx="30" cy="13.500" r="3"/><circle cx="36" cy="21.500" r="3"/>@break
                    @default<path d="M24 5l5.800 12 13.200 1.800-9.600 9.200 2.400 13L24 34.700 12.200 41l2.400-13L5 18.800 18.200 17z"/>
                  @endswitch
                </svg>
              @endif
            </div>
            <h3>{{ $e->nama_eskul }}</h3>
            @if (filled($e->deskripsi))<p>{!! nl2br(e($e->deskripsi)) !!}</p>@endif
            @if (filled($e->jadwal))<small>{{ $e->jadwal }}</small>@endif
          </article>
        @empty
          <p>Data ekstrakurikuler belum tersedia.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection
