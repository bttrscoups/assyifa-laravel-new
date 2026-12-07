{{-- Field foto: diunggah saat tambah data, hanya bisa diganti saat ubah data --}}
@php($ada = isset($item) && $item?->fotoUrl())
@php($fid = $id ?? $name)
<div class="field">
  <label for="{{ $fid }}">{{ $label ?? 'Foto' }}</label>
  @if ($ada)
    <img class="preview foto-46" src="{{ $item->fotoUrl() }}" alt="Foto saat ini">
  @endif
  <div class="file-pick">
    <label class="pick" for="{{ $fid }}">Pilih Foto</label>
    <input type="file" id="{{ $fid }}" name="{{ $name }}" accept="image/*">
    <span class="file-name">{{ $ada ? 'Sudah ada berkas' : 'Belum ada berkas' }}</span>
  </div>
  <div class="hint">{{ $ada ? 'Pilih foto baru untuk mengganti. Foto lama tidak bisa dihapus tanpa diganti.' : 'Foto diunggah saat tambah data (maks. 2 MB).' }}</div>
  @error($name) <div class="err">{{ $message }}</div> @enderror
</div>
