@extends('layouts.site')

@section('title', 'Galeri Kegiatan | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Berita dan dokumentasi kegiatan terbaru PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Galeri</span>
      <h1>Kabar &amp; kegiatan terbaru</h1>
      <p>Cerita keseruan anak-anak AS-SYIFA belajar, bermain, dan berkegiatan bersama.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      @if ($terbaru->isEmpty())
        <div class="news-empty">
          <div class="news-empty-icon">📰</div>
          <h2>Belum ada berita kegiatan</h2>
          <p>Kabar kegiatan sekolah akan tampil di sini segera setelah ditambahkan.</p>
        </div>
      @else
        <div class="news" id="news" aria-roledescription="carousel" aria-label="Berita kegiatan terbaru">
          <div class="news-head">
            <h2 class="news-title">Terbaru</h2>
            <div class="news-ctrl">
              <button type="button" class="news-arrow" id="newsPrev" aria-label="Berita sebelumnya">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button>
              <button type="button" class="news-arrow" id="newsNext" aria-label="Berita berikutnya">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button>
            </div>
          </div>

          <div @class(['news-track', 'few' => $terbaru->count() <= 2]) id="newsTrack">
            @foreach ($terbaru as $item)
              @include('partials.berita-card', ['item' => $item])
            @endforeach
          </div>

          <div class="news-dots" id="newsDots" role="tablist" aria-label="Pilih berita"></div>
        </div>
      @endif

      @if ($semua->total() > $terbaru->count())
        <div class="news-all">
          <h2 class="news-title">Semua kegiatan</h2>
          <div class="news-grid">
            @foreach ($semua as $item)
              @include('partials.berita-card', ['item' => $item])
            @endforeach
          </div>

          @if ($semua->hasPages())
            <nav class="pager" aria-label="Halaman berita">
              @if ($semua->onFirstPage())
                <span class="pager-btn disabled">&larr; Sebelumnya</span>
              @else
                <a class="pager-btn" href="{{ $semua->previousPageUrl() }}">&larr; Sebelumnya</a>
              @endif
              <span class="pager-info">Halaman {{ $semua->currentPage() }} dari {{ $semua->lastPage() }}</span>
              @if ($semua->hasMorePages())
                <a class="pager-btn" href="{{ $semua->nextPageUrl() }}">Berikutnya &rarr;</a>
              @else
                <span class="pager-btn disabled">Berikutnya &rarr;</span>
              @endif
            </nav>
          @endif
        </div>
      @endif
    </div>
  </section>
@endsection
