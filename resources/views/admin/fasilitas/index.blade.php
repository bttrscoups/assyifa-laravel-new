@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('heading', 'Kelola Fasilitas')

@section('content')
  <div class="grid">
    <div class="col-main">
      <section class="panel">
        <div class="panel-head">
          <h2>Data Fasilitas</h2>
          <button type="button" class="btn" data-modal-open="form">+ Tambah Data</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th class="c" style="width:44px">No</th>
                <th>Nama Fasilitas</th>
                <th>Deskripsi</th>
                <th class="c">Foto</th>
                <th class="c">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($data as $item)
                <tr @class(['is-editing' => $edit?->id_fasilitas === $item->id_fasilitas])>
                  <td class="c">{{ $loop->iteration }}</td>
                  <td>{{ $item->nama_fasilitas }}</td>
                  <td><div class="cell-text">{{ $item->deskripsi ?: '-' }}</div></td>
                  <td class="c">
                    @if ($item->fotoUrl())
                      <img class="thumb foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_fasilitas }}">
                    @else
                      <div class="foto-46 foto-kosong">Belum ada foto</div>
                    @endif
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('admin.fasilitas.index', ['ubah' => $item->id_fasilitas]) }}" class="btn btn-blue btn-sm">Ubah</a>
                      <form method="POST" action="{{ route('admin.fasilitas.destroy', $item->id_fasilitas) }}"
                            data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="empty">Belum ada data fasilitas.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      @include('admin.partials.confirm')
    </div>

    <div id="form" @class(['modal', 'open' => ($edit) || $errors->any()]) @if ($edit) data-edit="1" @endif>
      <section class="panel form-panel">
        <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        <h2>Form {{ $edit ? 'Ubah' : 'Tambah' }} Fasilitas</h2>
        <form method="POST" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.fasilitas.update', $edit->id_fasilitas) : route('admin.fasilitas.store') }}"
              data-confirm data-confirm-message="{{ $edit ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($edit) @method('PUT') @endif

          <div class="field">
            <label for="nama_fasilitas">Nama fasilitas</label>
            <input type="text" id="nama_fasilitas" name="nama_fasilitas" placeholder="Isi nama fasilitas" value="{{ old('nama_fasilitas', $edit->nama_fasilitas ?? '') }}" required>
            @error('nama_fasilitas') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Isi deskripsi">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto', 'label' => 'Foto fasilitas', 'item' => $edit])

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
