@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')

@section('content')
  <div class="page-head"><h2>Tambah Kegiatan</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('admin.kegiatan.store') }}" enctype="multipart/form-data">
      @include('admin.kegiatan._form')
    </form>
  </div>
@endsection
