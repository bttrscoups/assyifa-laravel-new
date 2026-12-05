@csrf
<div class="field">
  <label for="judul">Judul Kegiatan</label>
  <input type="text" id="judul" name="judul" value="{{ old('judul', $kegiatan->judul ?? '') }}" required>
  @error('judul') <div class="err">{{ $message }}</div> @enderror
</div>

<div class="field">
  <label for="tanggal">Tanggal</label>
  <input type="date" id="tanggal" name="tanggal"
         value="{{ old('tanggal', isset($kegiatan) ? $kegiatan->tanggal->format('Y-m-d') : '') }}" required>
  @error('tanggal') <div class="err">{{ $message }}</div> @enderror
</div>

<div class="field">
  <label for="lokasi">Lokasi</label>
  <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi ?? '') }}">
  @error('lokasi') <div class="err">{{ $message }}</div> @enderror
</div>

<div class="field">
  <label for="deskripsi">Deskripsi</label>
  <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $kegiatan->deskripsi ?? '') }}</textarea>
  @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
</div>

<div class="field">
  <label for="foto">Foto (maks. 2 MB)</label>
  @if (!empty($kegiatan->foto))
    <img class="preview" src="{{ asset('storage/'.$kegiatan->foto) }}" alt="Foto saat ini">
  @endif
  <input type="file" id="foto" name="foto" accept="image/*">
  @error('foto') <div class="err">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
  <button type="submit" class="btn">Simpan</button>
  <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline">Batal</a>
</div>
