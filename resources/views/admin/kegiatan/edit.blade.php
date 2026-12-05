@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')
  <div class="page-head"><h2>Edit Kegiatan</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan) }}" enctype="multipart/form-data">
      @method('PUT')
      @include('admin.kegiatan._form')
    </form>
  </div>
@endsection
