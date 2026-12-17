@extends('layouts.site')

@section('title', 'Testimoni | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Testimoni orang tua siswa PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Testimoni', 'teks' => 'Cerita orang tua tentang pengalaman anaknya di AS-SYIFA.', 'latar' => $foto['slide2'], 'grup' => 'profil'])
  @include('partials.gaya-konten')

  <section class="section">
    <div class="container">
      <div class="konten-judul reveal"><h2>Kata orang tua</h2></div>
      @include('partials.testimoni')
    </div>
  </section>
@endsection
