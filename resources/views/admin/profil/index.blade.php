@extends('layouts.admin')

@section('title', 'Kelola Profil Sekolah')
@section('heading', 'Kelola Profil Sekolah')

@section('content')
  <div class="grid">
    <div class="col-main">
      <section class="panel">
        <div class="panel-head">
          <h2>Data Profil Sekolah</h2>
          <button type="button" class="btn" data-modal-open="form">+ Tambah Data</button>
        </div>
        @forelse ($data as $item)
          <article @class(['profil-card', 'is-editing' => $edit?->id_profil === $item->id_profil])>
            <div class="profil-foto">
              @if ($item->fotoUrl())
                <img class="foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_kepala_sekolah }}">
              @else
                <div class="foto-46 foto-kosong">Belum ada foto</div>
              @endif
              <span class="profil-no">Data ke-{{ $loop->iteration }}</span>
            </div>

            <div class="profil-isi">
              <div class="profil-top">
                <div>
                  <div class="profil-label">Nama kepala sekolah</div>
                  <h3>{{ $item->nama_kepala_sekolah ?: '-' }}</h3>
                  <div class="profil-tgl">Diperbarui {{ $item->diperbaruiIndo() }}</div>
                </div>
                <div class="actions">
                  <a href="{{ route('admin.profil.index', ['ubah' => $item->id_profil]) }}" class="btn btn-blue btn-sm">Ubah</a>
                  <form method="POST" action="{{ route('admin.profil.destroy', $item->id_profil) }}"
                        data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                  </form>
                </div>
              </div>

              <div class="profil-grid">
                @foreach ([
                  'deskripsi' => 'Deskripsi profil',
                  'sambutan_kepala_sekolah' => 'Sambutan',
                  'sejarah' => 'Sejarah',
                  'visi' => 'Visi',
                  'misi' => 'Misi',
                  'tujuan' => 'Tujuan',
                ] as $kolom => $judul)
                  <div class="profil-blok">
                    <div class="profil-label">{{ $judul }}</div>
                    <div class="profil-teks">{{ filled($item->$kolom) ? $item->$kolom : '-' }}</div>
                  </div>
                @endforeach
              </div>
            </div>
          </article>
        @empty
          <div class="empty">Belum ada data profil sekolah.</div>
        @endforelse
      </section>

      @include('admin.partials.confirm')
    </div>

    <div id="form" @class(['modal', 'open' => ($edit) || $errors->any()]) @if ($edit) data-edit="1" @endif>
      <section class="panel form-panel">
        <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        <h2>Form {{ $edit ? 'Ubah' : 'Tambah' }} Profil Sekolah</h2>
        <form method="POST" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.profil.update', $edit->id_profil) : route('admin.profil.store') }}"
              data-confirm data-confirm-message="{{ $edit ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($edit) @method('PUT') @endif

          <div class="field">
            <label for="nama_kepala_sekolah">Nama kepala sekolah</label>
            <input type="text" id="nama_kepala_sekolah" name="nama_kepala_sekolah" placeholder="Isi nama kepala sekolah" value="{{ old('nama_kepala_sekolah', $edit->nama_kepala_sekolah ?? '') }}" required>
            @error('nama_kepala_sekolah') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="deskripsi">Deskripsi profil (bagian atas beranda)</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Isi deskripsi profil sekolah">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
            <div class="hint">Satu baris = satu paragraf.</div>
            @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="sambutan_kepala_sekolah">Sambutan</label>
            <textarea id="sambutan_kepala_sekolah" name="sambutan_kepala_sekolah" placeholder="Isi sambutan">{{ old('sambutan_kepala_sekolah', $edit->sambutan_kepala_sekolah ?? '') }}</textarea>
            @error('sambutan_kepala_sekolah') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="sejarah">Sejarah</label>
            <textarea id="sejarah" name="sejarah" placeholder="Isi sejarah singkat sekolah">{{ old('sejarah', $edit->sejarah ?? '') }}</textarea>
            <div class="hint">Satu baris = satu tahap. Tulis "Tahun | isi" (contoh: 2009 | Sekolah berdiri) agar tahun tampil sebagai judul.</div>
            @error('sejarah') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="visi">Visi</label>
            <textarea id="visi" name="visi" placeholder="Isi visi">{{ old('visi', $edit->visi ?? '') }}</textarea>
            @error('visi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="misi">Misi</label>
            <textarea id="misi" name="misi" placeholder="Isi misi">{{ old('misi', $edit->misi ?? '') }}</textarea>
            <div class="hint">Satu baris = satu butir misi.</div>
            @error('misi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="tujuan">Tujuan</label>
            <textarea id="tujuan" name="tujuan" placeholder="Isi tujuan">{{ old('tujuan', $edit->tujuan ?? '') }}</textarea>
            <div class="hint">Satu baris = satu butir tujuan.</div>
            @error('tujuan') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto_kepala_sekolah', 'label' => 'Foto kepala sekolah', 'item' => $edit])

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.profil.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
