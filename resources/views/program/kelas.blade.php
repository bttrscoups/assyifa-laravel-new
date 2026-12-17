@extends('layouts.site')

@section('title', 'Kelas | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Kelompok kelas PAUD/TK AS-SYIFA sesuai tahap usia anak.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Kelas', 'teks' => 'Kelompok belajar yang disusun sesuai tahap usia anak.', 'latar' => $foto['slide2'], 'grup' => 'program'])

  <section class="section" id="kelas">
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
@endsection
