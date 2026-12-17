@extends('layouts.site')

@section('title', 'Sejarah | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Sejarah singkat berdirinya PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Sejarah', 'teks' => 'Perjalanan PAUD/TK AS-SYIFA dari awal berdiri hingga kini.', 'latar' => $foto['slide4'], 'grup' => 'profil'])

  <section class="section history-page" id="sejarah">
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
@endsection
