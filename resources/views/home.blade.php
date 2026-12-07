@extends('layouts.site')

@section('title', 'PAUD/TK AS-SYIFA Kramat Jati | Bermain, Belajar, dan Bertumbuh Bersama')
@section('description', 'Company profile PAUD/TK AS-SYIFA Kramat Jati, Jakarta Timur. PAUD rasa TK dengan pembelajaran tematik, biaya terjangkau, dan layanan inklusif sejak 2009.')

@section('content')
  <!-- HERO SLIDER (layar penuh, bisa digeser) -->
  <section class="sh" id="beranda" aria-roledescription="carousel" aria-label="Foto sekolah">
    <div class="sh-viewport" id="shViewport">
      <div class="sh-track" id="shTrack">

        <article class="sh-slide is-active" aria-roledescription="slide" aria-label="1 dari 4">
          <img src="{{ $fotoBeranda['slide1'] }}" alt="Gerbang depan PAUD/TK AS-SYIFA dengan perosotan warna-warni" draggable="false">
          <div class="sh-content">
            <div class="sh-copy">
              <p class="sh-kicker">Selamat datang di</p>
              <h1 class="sh-title">PAUD/TK AS-SYIFA</h1>
              <p class="sh-text"> <strong>"Membentuk Karakter Baik, Menumbuhkan Generasi Berakhlak"</strong>.</p>
              <p class="sh-text"> PAUD/TK AS-SYIFA merupakan Lembaga pendidikan anak usia dini yang mengedepankan pembentukan karakter, pembiasaan perilaku positif, dan pendampingan tumbuh kembang anak.</p>
              <div class="sh-cta"><a href="#profil" class="sh-btn">Kenali Kami</a><a href="#kontak" class="sh-btn ghost">Lokasi &amp; Kontak</a></div>
            </div>
          </div>
        </article>

        <article class="sh-slide" aria-roledescription="slide" aria-label="2 dari 4">
          <img src="{{ $fotoBeranda['slide2'] }}" draggable="false" loading="lazy">
          <div class="sh-content">
            <div class="sh-copy">
              <h2 class="sh-title">Belajar dengan Pendampingan Penuh Kasih</h2>
              <p class="sh-text">Setiap anak mendapatkan perhatian dan bimbingan dalam proses belajar serta tumbuh kembang sesuai tahap usianya.</p>
              <div class="sh-cta"><a href="#guru" class="sh-btn">Kenalan dengan guru</a></div>
            </div>
          </div>
        </article>

        <article class="sh-slide" aria-roledescription="slide" aria-label="3 dari 4">
          <img src="{{ $fotoBeranda['slide3'] }}" alt="Area bermain ayunan dan komedi putar" draggable="false" loading="lazy">
          <div class="sh-content">
            <div class="sh-copy">
              <p class="sh-kicker">Cara belajar kami</p>
              <h2 class="sh-title">Bermain, Belajar, dan Berkembang</h2>
              <p class="sh-text">Beragam kegiatan pembelajaran yang menyenangkan untuk mendukung kreativitas, kemandirian, dan perkembangan anak sesuai tahap usianya
                tombol lihat program kami.</p>
              <div class="sh-cta"><a href="#metode" class="sh-btn">Lihat metode belajar</a></div>
            </div>
          </div>
        </article>

        <article class="sh-slide" aria-roledescription="slide" aria-label="4 dari 4">
          <img src="{{ $fotoBeranda['slide4'] }}" alt="Papan nama Sekolah As-Syifa Kramat Jati" draggable="false" loading="lazy">
          <div class="sh-content">
            <div class="sh-copy">
              <p class="sh-kicker">Sejak 2009</p>
              <h2 class="sh-title">Mengenal AS-SYIFA Lebih Dekat</h2>
              <p class="sh-text">@if (filled($kontak?->alamat)){{ $kontak->alamat }}. @endif Yuk, kunjungi dan kenali lebih dekat.</p>
              <div class="sh-cta"><a href="#kontak" class="sh-btn">Lihat lokasi</a></div>
            </div>
          </div>
        </article>

      </div>
    </div>

    <button type="button" class="sh-arrow prev" id="shPrev" aria-label="Foto sebelumnya">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <button type="button" class="sh-arrow next" id="shNext" aria-label="Foto berikutnya">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    
    <div class="sh-dots" id="shDots" role="tablist" aria-label="Pilih foto"></div>
  </section>

  <!-- PROFIL -->
  <section class="section" id="profil">
    <div class="container two-col">
      <div class="reveal">
        <span class="eyebrow">Profil Sekolah</span>
        <h2>Lebih dari 17 tahun menemani tumbuh kembang anak</h2>
        @foreach (\App\Models\ProfilSekolah::paragraf($profil?->deskripsi) as $paragraf)
          <p>{{ $paragraf }}</p>
        @endforeach
      </div>
      <div class="reveal profile-photos">
        <img src="{{ $fotoBeranda['profil1'] }}" alt="Foto PAUD/TK AS-SYIFA" class="p1">
        <img src="{{ $fotoBeranda['profil2'] }}" alt="Kegiatan PAUD/TK AS-SYIFA" class="p2">
      </div>
    </div>

    @if ($profil && (filled($profil->sambutan_kepala_sekolah) || $profil->fotoUrl()))
      <div class="container">
        <div class="sambutan reveal">
          @if ($profil->fotoUrl())
            <img class="sambutan-foto" src="{{ $profil->fotoUrl() }}" alt="Foto {{ $profil->nama_kepala_sekolah }}" loading="lazy">
          @endif
          <div class="sambutan-body">
            <span class="eyebrow">Sambutan Kepala Sekolah</span>
            @if (filled($profil->sambutan_kepala_sekolah))
              <div class="sambutan-teks">{!! nl2br(e($profil->sambutan_kepala_sekolah)) !!}</div>
            @endif
            <p class="sambutan-nama"><strong>{{ $profil->nama_kepala_sekolah }}</strong><small>Kepala Sekolah</small></p>
          </div>
        </div>
      </div>
    @endif
  </section>

  <!-- KELAS -->
  <section class="section alt" id="kelas">
    <div class="container">
      <div class="head center reveal">
        <span class="eyebrow">Kelas</span>
        <h2>Belajar sesuai tahap usia anak</h2>
      </div>
      <div class="cards three">
        @foreach ($kelas as $p)
          <article class="card {{ ['c-blue', 'c-yellow', 'c-red'][$loop->index % 3] }} reveal">
            @if ($p->fotoUrl())
              <img class="card-photo" src="{{ $p->fotoUrl() }}" alt="{{ $p->nama_program }}" loading="lazy">
            @endif
            @if (filled($p->usia))
              <div class="age">{{ $p->usia }}</div>
            @endif
            <h3>{{ $p->nama_program }}</h3>
            @if (filled($p->deskripsi))
              <p>{!! nl2br(e($p->deskripsi)) !!}</p>
            @endif
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- METODE -->
  <section class="section" id="metode">
    <div class="container">
      <div class="head center reveal">
        <span class="eyebrow">Metode Pembelajaran</span>
        <h2>Belajar yang menyenangkan, setiap anak diperhatikan</h2>
      </div>
      <div class="cards six">
        @foreach ($metode as $m)
          <div class="mini reveal">@if ($m->fotoUrl())<img class="mini-photo" src="{{ $m->fotoUrl() }}" alt="{{ $m->nama_program }}" loading="lazy">@endif<h4>{{ $m->nama_program }}</h4><p>{!! nl2br(e($m->metode_pembelajaran)) !!}</p></div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- SEJARAH -->
  <section class="section history" id="sejarah">
    <div class="container two-col">
      <div class="reveal">
        <span class="eyebrow light">Sejarah Singkat</span>
        <h2>Tumbuh dari kepercayaan masyarakat</h2>
      </div>
      <div class="timeline reveal">
        @foreach (\App\Models\ProfilSekolah::linimasa($profil?->sejarah) as $t)
          <div class="tl-item">@if ($t['judul'])<b>{{ $t['judul'] }}</b>@endif<p>{{ $t['isi'] }}</p></div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- VISI MISI -->
  <section class="section" id="visimisi">
    <div class="container">
      <div class="head center reveal">
        <span class="eyebrow">Visi, Misi &amp; Tujuan</span>
        <h2>Arah dan komitmen kami</h2>
      </div>
      <div class="vision reveal">
        <h3>Visi</h3>
        @if (filled($profil?->visi))
          <p>{{ $profil->visi }}</p>
        @endif
      </div>
      <div class="two-col top">
        <div class="panel reveal">
          <h3>Misi</h3>
          <ol>
        @foreach (\App\Models\ProfilSekolah::daftar($profil?->misi) as $butir)
              <li>{{ $butir }}</li>
        @endforeach
          </ol>
        </div>
        <div class="panel gold reveal">
          <h3>Tujuan</h3>
          <ul>
            @foreach (\App\Models\ProfilSekolah::daftar($profil?->tujuan) as $butir)
              <li>{{ $butir }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- PROFIL GURU -->
  <section class="section teachers-section" id="guru">
    <div class="container">
      <div class="head center reveal">
        <span class="eyebrow">Keluarga AS-SYIFA</span>
        <h2>Kenalan dengan guru-guru hebat kami! 🌈</h2>
        <p class="section-intro">Guru yang mendampingi anak belajar, bermain, dan tumbuh dengan penuh perhatian.</p>
      </div>
      <div class="teacher-grid">
        @foreach ($pengajar as $g)
          @php $warnaAvatar = ['peach', 'blue', 'yellow', 'mint', 'lilac'][$loop->index % 5]; @endphp
          <article class="teacher-card reveal">
            <div class="teacher-avatar {{ $warnaAvatar }} {{ $g->fotoUrl() ? 'has-photo' : '' }}">
              @if ($g->fotoUrl())
                <img src="{{ $g->fotoUrl() }}" alt="{{ $g->nama_pengajar }}" loading="lazy">
              @else
                👩‍🏫
              @endif
            </div>
            <span class="teacher-tag">{{ $g->kelompok }}</span>
            <h3>{{ $g->nama_pengajar }}</h3>
            <p>{{ $g->jabatan }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- KONTAK -->
  @php
    $waUrl = $kontak?->waUrl('Halo PAUD/TK As-Syifa, saya ingin bertanya informasi pendaftaran.');
    $petaUrl = $kontak?->petaEmbedUrl();
    $telUrl = $kontak?->teleponUrl();
    $igHandle = $kontak?->instagramHandle();
  @endphp
  <section class="section" id="kontak">
    <div class="container two-col">
      <div class="reveal">
        <span class="eyebrow">Kontak &amp; Lokasi</span>
        <h2>Yuk, kunjungi dan kenali lebih dekat</h2>
        <ul class="contact">
          @if (filled($kontak?->alamat))
            <li><i>📍</i><div><b>Alamat</b>{{ $kontak->alamat }}</div></li>
          @endif
          @if (filled($kontak?->jam_operasional))
            <li><i>🕒</i><div><b>Jam Operasional</b>{{ $kontak->jam_operasional }}</div></li>
          @endif
          @if ($waUrl)
          <li class="contact-action whatsapp"><span class="whatsapp-logo" aria-label="Logo WhatsApp" role="img"><svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C8.87 3 3.04 8.78 3.04 15.9c0 2.28.6 4.5 1.74 6.46L3 29l6.83-1.78a13.1 13.1 0 0 0 6.2 1.57h.01c7.16 0 13-5.79 13-12.9A12.83 12.83 0 0 0 16.04 3Zm0 23.6h-.01a10.8 10.8 0 0 1-5.5-1.5l-.4-.24-4.05 1.05 1.08-3.92-.26-.41a10.62 10.62 0 0 1-1.65-5.68c0-5.93 4.86-10.76 10.8-10.76 2.88 0 5.59 1.12 7.63 3.15a10.65 10.65 0 0 1 3.16 7.6c0 5.93-4.85 10.76-10.8 10.76Zm5.93-8.06c-.32-.16-1.9-.93-2.2-1.04-.3-.11-.51-.16-.73.16-.22.32-.84 1.04-1.03 1.25-.19.22-.38.24-.7.08-.32-.16-1.35-.5-2.57-1.58-.95-.84-1.6-1.88-1.79-2.2-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.57.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.73-1.74-1-2.38-.26-.62-.53-.54-.73-.55h-.62c-.22 0-.57.08-.87.4-.3.32-1.14 1.1-1.14 2.67s1.17 3.1 1.33 3.31c.16.22 2.3 3.5 5.57 4.9.78.34 1.39.54 1.87.69.79.25 1.5.21 2.06.13.63-.09 1.9-.77 2.17-1.52.27-.75.27-1.39.19-1.52-.08-.13-.3-.21-.62-.37Z"/></svg></span><div><b>WhatsApp</b><a href="{{ $waUrl }}" target="_blank" rel="noopener">Chat kami di WhatsApp ↗</a><small>+{{ $kontak->waNumber() }}</small></div></li>
          @endif
          @if ($telUrl)
          <li class="contact-action"><i>📞</i><div><b>Telepon</b><a href="{{ $telUrl }}">{{ $kontak->telepon }} · Klik untuk menelepon</a></div></li>
          @endif
          @if (filled($kontak?->email))
          <li class="contact-action email"><span class="brand-logo gmail-logo" role="img" aria-label="Logo Gmail"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M3 6.5A2.5 2.5 0 0 1 5.5 4H7v16H5a2 2 0 0 1-2-2z"/><path fill="#34A853" d="M17 4h1.5A2.5 2.5 0 0 1 21 6.5V18a2 2 0 0 1-2 2h-2z"/><path fill="#EA4335" d="M3 6.5V6a2 2 0 0 1 3.2-1.6L12 9l5.8-4.6A2 2 0 0 1 21 6v.5l-9 7z"/><path fill="#C5221F" d="M3 6.5 12 13.5v-4.5L6.2 4.4A2 2 0 0 0 3 6z"/><path fill="#FBBC04" d="M21 6.5 12 13.5v-4.5l5.8-4.6A2 2 0 0 1 21 6z"/></svg></span><div><b>Email</b><a href="mailto:{{ $kontak->email }}?subject=Informasi%20PAUD%2FTK%20As-Syifa">Kirim email ↗</a><small>{{ $kontak->email }}</small></div></li>
          @endif
          @if ($igHandle)
          <li class="contact-action instagram"><span class="brand-logo instagram-logo" role="img" aria-label="Logo Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="igGradient" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#FFDC80"/><stop offset=".45" stop-color="#F77737"/><stop offset=".72" stop-color="#E1306C"/><stop offset="1" stop-color="#833AB4"/></linearGradient></defs><rect x="2" y="2" width="20" height="20" rx="6" fill="url(#igGradient)"/><rect x="6.5" y="6.5" width="11" height="11" rx="3.5" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="12" cy="12" r="2.7" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="17.4" cy="6.8" r="1.1" fill="#fff"/></svg></span><div><b>Instagram</b><a href="https://www.instagram.com/{{ $igHandle }}/" target="_blank" rel="noopener">Buka @{{ $igHandle }} ↗</a></div></li>
          @endif
        </ul>
      </div>
      <div class="map reveal">
        @if ($petaUrl)
        <iframe title="Lokasi PAUD/TK AS-SYIFA" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="{{ $petaUrl }}"></iframe>
        @endif
      </div>
    </div>
  </section>
@endsection
