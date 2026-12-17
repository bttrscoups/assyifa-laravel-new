@extends('layouts.site')

@section('title', 'Visi & Misi | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Visi, misi, dan tujuan PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Visi & Misi', 'teks' => 'Arah dan komitmen kami dalam mendidik anak usia dini.', 'latar' => $foto['slide3'], 'grup' => 'profil'])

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
@endsection
