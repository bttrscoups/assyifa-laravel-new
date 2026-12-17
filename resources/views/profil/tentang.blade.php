@extends('layouts.site')

@section('title', 'Tentang Kami | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Profil singkat PAUD/TK AS-SYIFA Kramat Jati, Jakarta Timur.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Tentang Kami', 'teks' => 'Mengenal PAUD/TK AS-SYIFA Kramat Jati lebih dekat.', 'latar' => $foto['slide2'], 'grup' => 'profil'])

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
        <img src="{{ $foto['profil1'] }}" alt="Foto PAUD/TK AS-SYIFA" class="p1">
        <img src="{{ $foto['profil2'] }}" alt="Kegiatan PAUD/TK AS-SYIFA" class="p2">
      </div>
    </div>
  </section>
@endsection
