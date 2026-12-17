@extends('layouts.site')

@section('title', 'Kenapa As-Syifa | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Alasan memilih PAUD/TK AS-SYIFA Kramat Jati untuk pendidikan anak usia dini.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Kenapa As-Syifa', 'teks' => 'Alasan orang tua mempercayakan langkah pertama anaknya kepada kami.', 'latar' => $foto['slide1'], 'grup' => 'profil'])
  @include('partials.gaya-konten')

  <section class="section">
    <div class="container kenapa">
      <div class="kenapa-foto reveal">
        <img src="{{ $foto['slide2'] }}" alt="Anak-anak dan guru PAUD/TK AS-SYIFA">
      </div>
      <div>
        <h2 class="reveal">Kenapa memilih PAUD/TK AS-SYIFA?</h2>
        <ul class="kenapa-daftar">
          @foreach ($alasan as $a)
            <li class="reveal">
              <span class="kenapa-ikon"><svg viewBox="0 0 24 24" aria-hidden="true">
                @switch($a['ikon'] ?? '')
                  @case('sekolah')<path d="M3 21h18M5 21V9l7-5 7 5v12M10 21v-6h4v6"/>@break
                  @case('guru')<path d="M2 9l10-5 10 5-10 5zM6 11.5V16c0 1.5 2.7 3 6 3s6-1.5 6-3v-4.5M22 9v6"/>@break
                  @case('hati')<path d="M12 20s-8-4.8-8-10.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 8 2.5C20 15.200 12 20 12 20z"/>@break
                  @case('main')<rect x="3" y="12" width="8" height="8" rx="1.5"/><rect x="13" y="12" width="8" height="8" rx="1.5"/><rect x="8" y="3" width="8" height="8" rx="1.5"/>@break
                  @case('biaya')<rect x="3" y="6" width="18" height="13" rx="2.5"/><path d="M3 10h18M15 15h3"/>@break
                  @default<circle cx="12" cy="12" r="9"/><path d="M8 12.500l3 3 5-6"/>
                @endswitch
              </svg></span>
              <div><h3>{{ $a['judul'] }}</h3><p>{{ $a['isi'] }}</p></div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>
@endsection
