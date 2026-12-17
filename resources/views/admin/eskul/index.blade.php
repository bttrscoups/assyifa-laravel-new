@extends('layouts.admin')

@section('title', 'Kelola Ekstrakurikuler')
@section('heading', 'Kelola Ekstrakurikuler')

@section('content')
  <div class="grid">
    <div class="col-main">
      <section class="panel">
        <div class="panel-head">
          <h2>Data Ekstrakurikuler</h2>
          <button type="button" class="btn" data-modal-open="form">+ Tambah Data</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th class="c" style="width:44px">No</th>
                <th>Nama Ekstrakurikuler</th>
                <th>Deskripsi</th>
                <th>Jadwal</th>
                <th class="c">Foto</th>
                <th class="c">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($data as $item)
                <tr @class(['is-editing' => $edit?->id_eskul === $item->id_eskul])>
                  <td class="c">{{ $loop->iteration }}</td>
                  <td>{{ $item->nama_eskul }}</td>
                  <td><div class="cell-text">{{ $item->deskripsi ?: '-' }}</div></td>
                  <td>{{ $item->jadwal ?: '-' }}</td>
                  <td class="c">
                    @if ($item->fotoUrl())
                      <img class="thumb foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_eskul }}">
                    @else
                      <span class="thumb-empty">-</span>
                    @endif
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('admin.eskul.index', ['ubah' => $item->id_eskul]) }}" class="btn btn-blue btn-sm">Ubah</a>
                      <form method="POST" action="{{ route('admin.eskul.destroy', $item->id_eskul) }}"
                            data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="empty">Belum ada data ekstrakurikuler.</td></tr>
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
        <h2>Form {{ $edit ? 'Ubah' : 'Tambah' }} Ekstrakurikuler</h2>
        <form method="POST" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.eskul.update', $edit->id_eskul) : route('admin.eskul.store') }}"
              data-confirm data-confirm-message="{{ $edit ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($edit) @method('PUT') @endif

          <div class="field">
            <label for="nama_eskul">Nama ekstrakurikuler</label>
            <input type="text" id="nama_eskul" name="nama_eskul" placeholder="Isi nama ekstrakurikuler" value="{{ old('nama_eskul', $edit->nama_eskul ?? '') }}" required>
            @error('nama_eskul') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Isi deskripsi">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
          </div>

          <div class="field">
            <label for="jadwal">Jadwal (opsional)</label>
            <input type="text" id="jadwal" name="jadwal" maxlength="100" placeholder="Contoh: Sabtu, 08.00 - 09.00" value="{{ old('jadwal', $edit->jadwal ?? '') }}">
            @error('jadwal') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="ikon">Ikon</label>
            <select id="ikon" name="ikon" required>
              @foreach (\App\Models\Ekstrakurikuler::IKON as $kode => $label)
                <option value="{{ $kode }}" @selected(old('ikon', $edit->ikon ?? 'bintang') === $kode)>{{ $label }}</option>
              @endforeach
            </select>
            <div class="hint">Ikon hanya tampil di website bila fotonya belum diunggah.</div>
            @error('ikon') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto', 'label' => 'Foto ekstrakurikuler', 'item' => $edit])

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.eskul.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
