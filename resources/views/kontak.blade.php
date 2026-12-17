@extends('layouts.site')

@section('title', 'Kontak Kami | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Alamat, jam operasional, telepon, email, dan peta lokasi PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Kontak Kami', 'teks' => 'Hubungi kami atau datang langsung ke sekolah.', 'latar' => $foto['slide1']])

  @php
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
          @if ($telUrl)
          <li class="contact-action"><i>📞</i><div><b>Telepon</b><a href="{{ $telUrl }}">{{ $kontak->telepon }} · Klik untuk menelepon</a></div></li>
          @endif
          @if (filled($kontak?->email))
          <li class="contact-action email"><span class="brand-logo gmail-logo" role="img" aria-label="Logo Gmail"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M3 6.5A2.5 2.5 0 0 1 5.5 4H7v16H5a2 2 0 0 1-2-2z"/><path fill="#34A853" d="M17 4h1.5A2.5 2.5 0 0 1 21 6.5V18a2 2 0 0 1-2 2h-2z"/><path fill="#EA4335" d="M3 6.5V6a2 2 0 0 1 3.2-1.6L12 9l5.8-4.6A2 2 0 0 1 21 6v.5l-9 7z"/><path fill="#C5221F" d="M3 6.5 12 13.5v-4.5L6.2 4.4A2 2 0 0 0 3 6z"/><path fill="#FBBC04" d="M21 6.5 12 13.5v-4.5l5.8-4.6A2 2 0 0 1 21 6z"/></svg></span><div><b>Email</b><a href="mailto:{{ $kontak->email }}?subject=Informasi%20PAUD%2FTK%20As-Syifa">Kirim email ↗</a><small>{{ $kontak->email }}</small></div></li>
          @endif
          @if ($igHandle)
          <li class="contact-action instagram"><span class="brand-logo instagram-logo" role="img" aria-label="Logo Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="igGradient" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#FFDC80"/><stop offset=".45" stop-color="#F77737"/><stop offset=".72" stop-color="#E1306C"/><stop offset="1" stop-color="#833AB4"/></linearGradient></defs><rect x="2" y="2" width="20" height="20" rx="6" fill="url(#igGradient)"/><rect x="6.5" y="6.5" width="11" height="11" rx="3.5" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="12" cy="12" r="2.7" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="17.4" cy="6.8" r="1.1" fill="#fff"/></svg></span><div><b>Instagram</b><a href="https://www.instagram.com/{{ $igHandle }}/" target="_blank" rel="noopener">Buka  ↗</a></div></li>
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
