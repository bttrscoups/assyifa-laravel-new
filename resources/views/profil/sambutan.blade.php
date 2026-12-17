@extends('layouts.site')

@section('title', 'Sambutan Kepala Sekolah | PAUD/TK AS-SYIFA Kramat Jati')
@section('description', 'Sambutan Kepala Sekolah PAUD/TK AS-SYIFA Kramat Jati.')

@section('content')
  @include('partials.page-hero', ['judul' => 'Sambutan Kepala Sekolah', 'teks' => 'Pesan hangat untuk orang tua dan calon peserta didik.', 'latar' => $foto['slide1'], 'grup' => 'profil'])

  {{-- Gaya khusus halaman ini: nama kepala sekolah di bawah foto --}}
  <style>
    .sambutan-kepala{flex:none;width:200px;text-align:center}
    .sambutan-kepala .sambutan-foto{margin:0 auto 14px}
    .sambutan-kepala .sambutan-nama{line-height:1.4;overflow-wrap:anywhere}
    @media(max-width:700px){.sambutan-kepala{width:100%}}
  </style>

  <section class="section">
    <div class="container">
      <div class="sambutan reveal">
        @if ($profil->fotoUrl())
          <div class="sambutan-kepala">
            <img class="sambutan-foto" src="{{ $profil->fotoUrl() }}" alt="Foto {{ $profil->nama_kepala_sekolah }}">
            <p class="sambutan-nama"><strong>{{ $profil->nama_kepala_sekolah }}</strong><small>Kepala Sekolah</small></p>
          </div>
        @endif
        <div class="sambutan-body">
          @if (filled($profil->sambutan_kepala_sekolah))
            <div class="sambutan-teks">{!! nl2br(e($profil->sambutan_kepala_sekolah)) !!}</div>
          @endif
          {{-- Tanpa foto, nama tetap tampil di bawah teks sambutan --}}
          @unless ($profil->fotoUrl())
            <p class="sambutan-nama"><strong>{{ $profil->nama_kepala_sekolah }}</strong><small>Kepala Sekolah</small></p>
          @endunless
        </div>
      </div>
    </div>
  </section>
@endsection
