@extends('layouts.admin')

@section('title', 'Kelola Galeri Kegiatan')
@section('heading', 'Kelola Galeri Kegiatan')

@section('content')
  <div class="grid">
    <div class="col-main">
      <section class="panel">
        <div class="panel-head">
          <h2>Data Kegiatan sekolah</h2>
          <button type="button" class="btn" data-modal-open="form">+ Tambah Data</button>
        </div>

        <form method="GET" class="search">
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kegiatan...">
          <button class="btn btn-gray btn-sm" type="submit">Cari</button>
        </form>

        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th class="c" style="width:44px">No</th>
                <th>Nama Kegiatan</th>
                <th>Deskripsi</th>
                <th>Tanggal Kegiatan</th>
                <th class="c">Foto</th>
                <th class="c">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($kegiatan as $item)
                <tr @class(['is-editing' => $edit?->id === $item->id])>
                  <td class="c">{{ $kegiatan->firstItem() + $loop->index }}</td>
                  <td>{{ $item->judul }}@if ($item->lokasi)<span class="sub">{{ $item->lokasi }}</span>@endif</td>
                  <td><div class="cell-text">{{ $item->deskripsi ?: '-' }}</div></td>
                  <td>{{ $item->tanggal->translatedFormat('d F Y') }}</td>
                  <td class="c">
                    @if ($item->fotoUrl())
                      <img class="thumb foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->judul }}">
                    @else
                      <div class="foto-46 foto-kosong">Belum ada foto</div>
                    @endif
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('admin.kegiatan.index', ['ubah' => $item->id, 'page' => $kegiatan->currentPage(), 'q' => request('q')]) }}" class="btn btn-blue btn-sm">Ubah</a>
                      <form method="POST" action="{{ route('admin.kegiatan.destroy', $item->id) }}"
                            data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="empty">Belum ada data kegiatan.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $kegiatan->links() }}
      </section>

      @include('admin.partials.confirm')
    </div>

    <div id="form" @class(['modal', 'open' => ($edit) || $errors->any()]) @if ($edit) data-edit="1" @endif>
      <section class="panel form-panel">
        <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        <h2>Form {{ $edit ? 'Ubah' : 'Tambah' }} Kegiatan</h2>
        <form method="POST" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.kegiatan.update', $edit->id) : route('admin.kegiatan.store') }}"
              data-confirm data-confirm-message="{{ $edit ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($edit) @method('PUT') @endif

          <div class="field">
            <label for="judul">Nama kegiatan</label>
            <input type="text" id="judul" name="judul" placeholder="Isi nama kegiatan" value="{{ old('judul', $edit->judul ?? '') }}" required>
            @error('judul') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Isi deskripsi">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="tanggal">Tanggal kegiatan</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $edit ? $edit->tanggal->format('Y-m-d') : '') }}" required>
            @error('tanggal') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="lokasi">Lokasi (opsional)</label>
            <input type="text" id="lokasi" name="lokasi" placeholder="Isi lokasi kegiatan" value="{{ old('lokasi', $edit->lokasi ?? '') }}">
            @error('lokasi') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto', 'label' => 'Foto kegiatan', 'item' => $edit])

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
