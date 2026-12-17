@extends('layouts.site')

@section('title', 'Guru | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Guru dan tenaga pengajar PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Guru', 'teks' => 'Kenalan dengan para pendamping belajar anak di AS-SYIFA.', 'latar' => $foto['slide2'], 'grup' => 'profil'])

  {{-- Gaya khusus halaman ini: foto guru besar, dua kartu per baris --}}
  <style>
    #guru{background:radial-gradient(circle at 4% 18%,#ffe7ab 0 90px,transparent 91px),radial-gradient(circle at 97% 88%,#cfeaf9 0 130px,transparent 131px),var(--cream)}
    .guru-judul{max-width:1000px;margin:0 auto clamp(30px,3.4vw,52px);text-align:center}
    .guru-judul h2{margin-bottom:14px!important}
    .guru-judul p{margin:0;font-size:1.12rem}
    .guru-grid{--kolom:4;--jarak:clamp(16px,1.8vw,28px);display:flex;flex-wrap:wrap;justify-content:center;gap:var(--jarak)}
    .guru-kartu{--warna:#cfeaf9;flex:0 0 calc((100% - (var(--kolom) - 1) * var(--jarak)) / var(--kolom));min-width:0;display:flex;flex-direction:column;padding:clamp(14px,1.4vw,22px);border-radius:36px;background:var(--warna);text-align:center}
    .guru-kartu:nth-child(4n+2){--warna:#ffe19a}
    .guru-kartu:nth-child(4n+3){--warna:#c9ecd8}
    .guru-kartu:nth-child(4n+4){--warna:#f8d0d6}
    .guru-foto{aspect-ratio:4/5;overflow:hidden;border:6px solid #fff;border-radius:50% 50% 26px 26px / 40% 40% 26px 26px;background:#fff;display:grid;place-items:center}
    .guru-foto img{width:100%;height:100%;object-fit:cover;object-position:center 25%;transition:transform .5s}
    .guru-kartu:hover .guru-foto img{transform:scale(1.05)}
    .guru-foto span{font-family:'Fredoka',sans-serif;font-size:5rem;color:var(--maroon)}
    .guru-info{flex:1;display:flex;flex-direction:column;align-items:center;padding:20px 4px 6px}
    .guru-info h3{font-size:1.6rem;margin-bottom:4px;overflow-wrap:anywhere}
    .guru-info p{margin:0 0 14px;font-size:1rem;line-height:1.45;color:#4d3a44}
    .guru-info small{margin-top:auto;background:#fff;color:var(--maroon-d);font-size:.9rem;font-weight:600;padding:5px 16px;border-radius:999px}
    @media(max-width:700px){
      #guru{background:var(--cream)}
      .guru-grid{--kolom:2;--jarak:12px}
      .guru-judul p{font-size:.95rem}
      .guru-kartu{padding:10px;border-radius:24px}
      .guru-foto{border-width:4px;border-radius:50% 50% 18px 18px / 40% 40% 18px 18px}
      .guru-info{padding:13px 2px 5px}
      .guru-info h3{font-size:1.1rem}
      .guru-info p{font-size:.84rem;margin-bottom:10px}
      .guru-info small{font-size:.76rem;padding:3px 11px}
    }
    #guru .container{width:min(1900px,calc(100% - 2 * clamp(14px,4vw,80px)))}
    #guru .guru-grid{--kolom:2;--jarak:clamp(18px,2vw,36px);padding-bottom:0}
    #guru .guru-kartu{position:static;flex-direction:row;align-items:center;gap:clamp(18px,2.4vw,48px);text-align:left}
    #guru .guru-foto{flex:0 0 56%;aspect-ratio:3/4;border-width:8px;border-radius:50% 50% 30px 30px / 37.5% 37.5% 30px 30px}
    #guru .guru-info{align-items:flex-start;padding:0 8px 0 0;min-width:0}
    #guru .guru-info h3{font-size:clamp(1.7rem,2.6vw,3.2rem);line-height:1.1;margin-bottom:10px;overflow-wrap:break-word}
    #guru .guru-info p{font-size:clamp(1.05rem,1.2vw,1.5rem);margin-bottom:18px}
    #guru .guru-info small{margin-top:0;font-size:clamp(.95rem,1vw,1.2rem);padding:6px 18px}
    @media(max-width:900px){
      #guru .guru-grid{--kolom:1}
      #guru .guru-info h3{font-size:clamp(1.5rem,5vw,2.4rem)}
    }
    @media(max-width:600px){
      #guru .guru-kartu{flex-direction:column;align-items:stretch;padding:14px;gap:16px;text-align:center}
      #guru .guru-foto{flex:none;border-width:6px}
      #guru .guru-info{align-items:center;padding:0 0 8px}
      #guru .guru-info p{margin-bottom:12px}
    }
  </style>

  <section class="section" id="guru">
    <div class="container">
      <div class="guru-judul reveal">
        <h2>Kenalan dengan guru-guru hebat kami!</h2>
        <p>Guru yang mendampingi anak belajar, bermain, dan tumbuh dengan penuh perhatian.</p>
      </div>

      <div class="guru-grid">
        @foreach ($pengajar as $g)
          <article class="guru-kartu reveal">
            <div class="guru-foto">
              @if ($g->fotoUrl())
                <img src="{{ $g->fotoUrl() }}" alt="Foto {{ $g->nama_pengajar }}" loading="lazy">
              @else
                <span aria-hidden="true">{{ mb_substr($g->nama_pengajar, 0, 1) }}</span>
              @endif
            </div>
            <div class="guru-info">
              <h3>{{ $g->nama_pengajar }}</h3>
              <p>{{ $g->jabatan }}</p>
              @if (filled($g->kelompok))<small>{{ $g->kelompok }}</small>@endif
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endsection
