@extends('layouts.admin')

@section('title', 'Kelola Kontak dan Lokasi')
@section('heading', 'Kelola Kontak dan Lokasi')

@section('content')
  <div class="grid">
    <div class="col-main">
      <section class="panel">
        <div class="panel-head">
          <h2>Data Kontak dan Lokasi</h2>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th class="c" style="width:44px">No</th>
                <th>Jam Operasional</th>
                <th>Alamat</th>
                <th>WhatsApp</th>
                <th class="c">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr class="is-editing">
                <td class="c">1</td>
                <td>{{ $kontak->jam_operasional ?: '-' }}</td>
                <td><div class="cell-clip">{{ $kontak->alamat ?: '-' }}</div></td>
                <td>{{ $kontak->nomor_whatsapp ?: '-' }}</td>
                <td>
                  <div class="actions">
                    <button type="button" class="btn btn-blue btn-sm" data-modal-open="form">Ubah</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <p class="hint" style="margin-top:10px">Data kontak hanya dapat diubah, tidak dapat ditambah atau dihapus.</p>
      </section>

      @include('admin.partials.confirm')
    </div>

    <div id="form" @class(['modal', 'open' => $errors->any()])>
      <section class="panel form-panel">
        <button type="button" class="modal-close" data-modal-close aria-label="Tutup">&times;</button>
        <h2>Form Ubah Kontak dan Lokasi</h2>
        <form method="POST" action="{{ route('admin.kontak.update', $kontak->id_kontak) }}"
              data-confirm data-confirm-message="Apakah Anda yakin ingin menyimpan perubahan data ini?">
          @csrf
          @method('PUT')

          <div class="field">
            <label for="jam_operasional">Jam operasional</label>
            <input type="text" id="jam_operasional" name="jam_operasional" placeholder="Isi jam operasional" value="{{ old('jam_operasional', $kontak->jam_operasional) }}">
            @error('jam_operasional') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" placeholder="Isi alamat">{{ old('alamat', $kontak->alamat) }}</textarea>
            @error('alamat') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" inputmode="tel" placeholder="Contoh: (021) 22043259" value="{{ old('telepon', $kontak->telepon) }}">
            @error('telepon') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="nomor_whatsapp">Nomor WhatsApp (62...)</label>
            <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" inputmode="tel" placeholder="Isi nomor WhatsApp (62...)" value="{{ old('nomor_whatsapp', $kontak->nomor_whatsapp) }}">
            @error('nomor_whatsapp') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Isi email" value="{{ old('email', $kontak->email) }}">
            @error('email') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="instagram">Instagram</label>
            <input type="text" id="instagram" name="instagram" placeholder="Isi Instagram" value="{{ old('instagram', $kontak->instagram) }}">
            @error('instagram') <div class="err">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label for="tautan_peta">Tautan atau Google Maps</label>
            <input type="text" id="tautan_peta" name="tautan_peta" placeholder="Isi tautan peta Google Maps" value="{{ old('tautan_peta', $kontak->tautan_peta) }}">
            @error('tautan_peta') <div class="err">{{ $message }}</div> @enderror
          </div>

          <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.kontak.index') }}" class="btn btn-gray">Batal</a>
          </div>
        </form>
      </section>
    </div>
  </div>
@endsection
