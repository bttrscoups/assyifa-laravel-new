@extends('layouts.admin')

@section('title', 'Kelola Program Sekolah')
@section('heading', 'Kelola Program Sekolah')

@section('content')
  <div class="grid">
    <div class="col-main">
      {{-- Data program sekolah --}}
      <section class="panel">
        <div class="panel-head">
          <h2>Data Program Sekolah</h2>
          <button type="button" class="btn" data-modal-open="form" data-modal-tipe="program">+ Tambah Data</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th class="c" style="width:44px">No</th>
                <th>Nama Program</th>
                <th>Metode</th>
                <th class="c">Foto</th>
                <th class="c">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($program as $item)
                <tr @class(['is-editing' => $editProgram?->id_program === $item->id_program])>
                  <td class="c">{{ $loop->iteration }}</td>
                  <td>{{ $item->nama_program }}</td>
                  <td><div class="cell-text">{{ $item->metode_pembelajaran ?: '-' }}</div></td>
                  <td class="c">
                    @if ($item->fotoUrl())
                      <img class="thumb foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_program }}">
                    @else
                      <div class="foto-46 foto-kosong">Belum ada foto</div>
                    @endif
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('admin.program.index', ['data' => 'program', 'ubah' => $item->id_program]) }}" class="btn btn-blue btn-sm">Ubah</a>
                      <form method="POST" action="{{ route('admin.program.destroy', $item->id_program) }}"
                            data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="empty">Belum ada data program sekolah.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      {{-- Data tenaga pengajar --}}
      <section class="panel">
        <div class="panel-head">
          <h2>Data Tenaga Pengajar</h2>
          <button type="button" class="btn" data-modal-open="form" data-modal-tipe="pengajar">+ Tambah Data</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th class="c" style="width:44px">No</th>
                <th>Nama Pengajar</th>
                <th>Kelompok dan Jabatan</th>
                <th class="c">Foto</th>
                <th class="c">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($pengajar as $item)
                <tr @class(['is-editing' => $editPengajar?->id_pengajar === $item->id_pengajar])>
                  <td class="c">{{ $loop->iteration }}</td>
                  <td>{{ $item->nama_pengajar }}</td>
                  <td>{{ $item->kelompok }}, {{ strtolower($item->jabatan) }}</td>
                  <td class="c">
                    @if ($item->fotoUrl())
                      <img class="thumb foto-46" src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_pengajar }}">
                    @else
                      <div class="foto-46 foto-kosong">Belum ada foto</div>
                    @endif
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('admin.program.index', ['data' => 'pengajar', 'ubah' => $item->id_pengajar]) }}" class="btn btn-blue btn-sm">Ubah</a>
                      <form method="POST" action="{{ route('admin.pengajar.destroy', $item->id_pengajar) }}"
                            data-confirm data-confirm-message="Apakah Anda yakin ingin menghapus data ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="empty">Belum ada data tenaga pengajar.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      @include('admin.partials.confirm')
    </div>

    <div id="form" @class(['modal', 'open' => ($editProgram || $editPengajar) || $errors->any()]) @if ($editProgram || $editPengajar) data-edit="1" @endif>
      <section class="panel form-panel">
        <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        @php($sedangUbah = $editProgram || $editPengajar)
        <h2>Form {{ $sedangUbah ? 'Ubah' : 'Tambah' }} Data</h2>

        <div class="field">
          <label for="pilihData">Pilih data yang dikelola</label>
          <select id="pilihData" @disabled($sedangUbah)>
            <option value="program" @selected($tipe === 'program')>Program Sekolah</option>
            <option value="pengajar" @selected($tipe === 'pengajar')>Tenaga Pengajar</option>
          </select>
        </div>

        {{-- Form program sekolah --}}
        <form method="POST" enctype="multipart/form-data" data-tipe-form="program" @if ($tipe !== 'program') hidden @endif
              action="{{ $editProgram ? route('admin.program.update', $editProgram->id_program) : route('admin.program.store') }}"
              data-confirm data-confirm-message="{{ $editProgram ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($editProgram) @method('PUT') @endif
          <input type="hidden" name="_tipe" value="program">

          <div class="field">
            <label for="nama_program">Nama program</label>
            <input type="text" id="nama_program" name="nama_program" placeholder="Isi nama program" value="{{ old('nama_program', $editProgram->nama_program ?? '') }}" required>
            @error('nama_program') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="usia">Rentang usia (untuk kartu kelas)</label>
            <input type="text" id="usia" name="usia" placeholder="Contoh: 4,5 – 5,5 th" value="{{ old('usia', $editProgram->usia ?? '') }}">
            @error('usia') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="deskripsi">Deskripsi (tampil di bagian Kelas)</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Isi deskripsi">{{ old('deskripsi', $editProgram->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="metode_pembelajaran">Metode pembelajaran (tampil di bagian Metode)</label>
            <textarea id="metode_pembelajaran" name="metode_pembelajaran" placeholder="Isi metode pembelajaran">{{ old('metode_pembelajaran', $editProgram->metode_pembelajaran ?? '') }}</textarea>
            @error('metode_pembelajaran') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto', 'id' => 'foto_program', 'label' => 'Foto program', 'item' => $editProgram])

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.program.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>

        {{-- Form tenaga pengajar --}}
        <form method="POST" enctype="multipart/form-data" data-tipe-form="pengajar" @if ($tipe !== 'pengajar') hidden @endif
              action="{{ $editPengajar ? route('admin.pengajar.update', $editPengajar->id_pengajar) : route('admin.pengajar.store') }}"
              data-confirm data-confirm-message="{{ $editPengajar ? 'Apakah Anda yakin ingin menyimpan perubahan data ini?' : 'Apakah Anda yakin ingin menyimpan data baru ini?' }}">
          @csrf
          @if ($editPengajar) @method('PUT') @endif
          <input type="hidden" name="_tipe" value="pengajar">

          <div class="field">
            <label for="kelompok">Kelompok</label>
            <select id="kelompok" name="kelompok" required>
              @foreach (['Pre-kindy', 'Kindy'] as $k)
                <option value="{{ $k }}" @selected(old('kelompok', $editPengajar->kelompok ?? '') === $k)>{{ $k }}</option>
              @endforeach
            </select>
            @error('kelompok') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="nama_pengajar">Nama pengajar</label>
            <input type="text" id="nama_pengajar" name="nama_pengajar" placeholder="Isi nama pengajar" value="{{ old('nama_pengajar', $editPengajar->nama_pengajar ?? '') }}" required>
            @error('nama_pengajar') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="jabatan">Jabatan</label>
            <select id="jabatan" name="jabatan" required>
              @foreach (['Guru kelas', 'Guru pendamping', 'Guru Mata Pelajaran'] as $j)
                <option value="{{ $j }}" @selected(old('jabatan', $editPengajar->jabatan ?? '') === $j)>{{ $j }}</option>
              @endforeach
            </select>
            @error('jabatan') <div class="err">{{ $message }}</div> @enderror
          </div>

          @include('admin.partials.foto', ['name' => 'foto', 'id' => 'foto_pengajar', 'label' => 'Foto pengajar', 'item' => $editPengajar])

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.program.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
