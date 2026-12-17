@extends('layouts.site')

@section('title', 'Metode Pembelajaran | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Metode pembelajaran di PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Metode Pembelajaran', 'teks' => 'Cara kami mendampingi anak belajar setiap hari.', 'latar' => $foto['slide3'], 'grup' => 'program'])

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
@endsection
