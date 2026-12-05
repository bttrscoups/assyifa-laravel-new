<article class="news-card">
  <a href="{{ route('galeri.show', $item) }}" class="news-link" draggable="false">
    <div class="news-img">
      @if ($item->fotoUrl())
        <img src="{{ $item->fotoUrl() }}" alt="{{ $item->judul }}" loading="lazy" draggable="false">
      @else
        <div class="news-img-empty"><img src="{{ asset('assets/logo-tk.png') }}" alt="" draggable="false"></div>
      @endif
      <span class="news-date">{{ $item->tanggalIndo() }}</span>
    </div>
    <div class="news-body">
      <h3>{{ $item->judul }}</h3>
      @if ($item->deskripsi)
        <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 140) }}</p>
      @endif
      <div class="news-meta">
        @if ($item->lokasi)<span>📍 {{ $item->lokasi }}</span>@endif
        <span class="news-more">Baca selengkapnya &rarr;</span>
      </div>
    </div>
  </a>
</article>
