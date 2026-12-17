@extends('layouts.site')

@section('title', 'PAUD/TK AS-SYIFA Kramat Jati | Bermain, Belajar, dan Bertumbuh Bersama')
@section('description', 'Company profile PAUD/TK AS-SYIFA Kramat Jati, Jakarta Timur. PAUD rasa TK dengan pembelajaran tematik, biaya terjangkau, dan layanan inklusif sejak 2009.')

@section('content')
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
              <div class="sh-cta"><a href="{{ route('profil') }}" class="sh-btn">Kenali Kami</a><a href="{{ route('kontak') }}" class="sh-btn ghost">Lokasi &amp; Kontak</a></div>
            </div>
          </div>
        </article>

        <article class="sh-slide" aria-roledescription="slide" aria-label="2 dari 4">
          <img src="{{ $fotoBeranda['slide2'] }}" alt="Anak-anak dan guru PAUD/TK AS-SYIFA" draggable="false" loading="lazy">
          <div class="sh-content">
            <div class="sh-copy">
              <h2 class="sh-title">Belajar dengan Pendampingan Penuh Kasih</h2>
              <p class="sh-text">Setiap anak mendapatkan perhatian dan bimbingan dalam proses belajar serta tumbuh kembang sesuai tahap usianya.</p>
              <div class="sh-cta"><a href="{{ route('profil.guru') }}" class="sh-btn">Kenalan dengan guru</a></div>
            </div>
          </div>
        </article>

        <article class="sh-slide" aria-roledescription="slide" aria-label="3 dari 4">
          <img src="{{ $fotoBeranda['slide3'] }}" alt="Area bermain ayunan dan komedi putar" draggable="false" loading="lazy">
          <div class="sh-content">
            <div class="sh-copy">
              <p class="sh-kicker">Cara belajar kami</p>
              <h2 class="sh-title">Bermain, Belajar, dan Berkembang</h2>
              <p class="sh-text">Beragam kegiatan pembelajaran yang menyenangkan untuk mendukung kreativitas, kemandirian, dan perkembangan anak sesuai tahap usianya.</p>
              <div class="sh-cta"><a href="{{ route('program.metode') }}" class="sh-btn">Lihat metode belajar</a></div>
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
              <div class="sh-cta"><a href="{{ route('kontak') }}" class="sh-btn">Lihat lokasi</a></div>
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

  <!-- FAKTA SINGKAT -->
  <section class="fakta" aria-label="Sekilas AS-SYIFA">
    <div class="container fakta-grid">
      @if ($tahunBerdiri)
        <div class="fakta-item"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V9l7-5 7 5v12M10 21v-6h4v6"/></svg><p><b>Sejak {{ $tahunBerdiri }}</b>Melayani Kramat Jati</p></div>
      @endif
      @if ($kelas->isNotEmpty())
        <div class="fakta-item"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 5a3.2 3.2 0 0 1 0 6.2M18 14.5c2.2.7 3.5 2.6 3.5 5.5"/></svg><p><b>{{ $kelas->count() }} kelompok kelas</b>Sesuai tahap usia anak</p></div>
      @endif
      @if ($metode->isNotEmpty())
        <div class="fakta-item"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 6.5C10 5 7 4.5 3 4.5v14c4 0 7 .5 9 2 2-1.5 5-2 9-2v-14c-4 0-7 .5-9 2zM12 6.5v14"/></svg><p><b>{{ $metode->count() }} metode belajar</b>Bermain sambil belajar</p></div>
      @endif
      @if (filled($kontak?->jam_operasional))
        <div class="fakta-item"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg><p><b>{{ $kontak->jam_operasional }}</b>Jam operasional</p></div>
      @endif
    </div>
  </section>

  <!-- TENTANG KAMI -->
  <section class="section">
    <div class="container two-col">
      <div class="reveal">
        <span class="eyebrow">Tentang Kami</span>
        <h2>Lebih dari 17 tahun menemani tumbuh kembang anak</h2>
        @foreach (array_slice(\App\Models\ProfilSekolah::paragraf($profil?->deskripsi), 0, 1) as $paragraf)
          <p>{{ $paragraf }}</p>
        @endforeach
        <div class="aksi">
          <a href="{{ route('profil') }}" class="btn">Tentang Kami</a>
          <a href="{{ route('profil.visimisi') }}" class="btn btn-outline">Visi &amp; Misi</a>
        </div>
      </div>
      <div class="reveal profile-photos">
        <img src="{{ $fotoBeranda['profil1'] }}" alt="Foto PAUD/TK AS-SYIFA" class="p1">
        <img src="{{ $fotoBeranda['profil2'] }}" alt="Kegiatan PAUD/TK AS-SYIFA" class="p2">
      </div>
    </div>
  </section>

  @if (config('sekolah.testimoni'))
    <!-- TESTIMONI -->
    @include('partials.gaya-konten')
    <section class="section">
      <div class="container">
        <div class="judul-baris reveal">
          <h2>Kata orang tua</h2>
          <a href="{{ route('profil.testimoni') }}" class="tautan">Semua testimoni &rarr;</a>
        </div>
        @include('partials.testimoni', ['testimoni' => array_slice(config('sekolah.testimoni'), 0, 3)])
      </div>
    </section>
  @endif

  @if ($berita->isNotEmpty())
    <!-- KEGIATAN TERBARU -->
    <section class="section alt">
      <div class="container">
        <div class="judul-baris reveal">
          <h2>Kegiatan terbaru</h2>
          <a href="{{ route('galeri') }}" class="tautan">Semua kegiatan &rarr;</a>
        </div>
        <div class="news-grid">
          @foreach ($berita as $item)
            @include('partials.berita-card', ['item' => $item])
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (config('sekolah.mitra'))
    <!-- KERJA SAMA: logo berjalan -->
    @include('partials.mitra', ['mitra' => config('sekolah.mitra')])
  @endif
@endsection

@push('scripts')
  {{-- Tautan lama seperti /#kontak (saat semua isi masih di satu halaman) dialihkan ke halaman barunya --}}
  <script>
    (function () {
      const tujuan = {{ \Illuminate\Support\Js::from([
        '#profil' => route('profil'), '#sejarah' => route('profil.sejarah'), '#visimisi' => route('profil.visimisi'),
        '#kelas' => route('program.kelas'), '#metode' => route('program.metode'), '#guru' => route('profil.guru'),
        '#kontak' => route('kontak'),
      ]) }}[location.hash];
      if (tujuan) location.replace(tujuan);
    })();
  </script>
@endpush
