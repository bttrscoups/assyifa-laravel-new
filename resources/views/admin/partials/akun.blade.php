{{-- Popup "Akun Saya" (layar penuh): admin mengubah nama, email, dan password miliknya sendiri --}}
@php($akun = auth()->user())
<div id="akunModal" role="dialog" aria-modal="true" aria-labelledby="akunJudul" @class(['modal', 'open' => $errors->akun->any()])>
  <section class="panel form-panel">
    <button type="button" class="modal-close" data-akun-close aria-label="Tutup">&times;</button>
    <h2 id="akunJudul">Akun Saya</h2>

    @if ($errors->akun->any())
      <div class="alert alert-error">Data akun belum bisa disimpan. Periksa kembali isian di bawah.</div>
    @endif

    <form method="POST" action="{{ route('admin.akun.update') }}"
          data-confirm data-confirm-message="Simpan perubahan akun admin?">
      @csrf
      @method('PUT')

      <div class="akun-bagian">
        <h3>Data akun</h3>
        <p class="hint">Email ini dipakai untuk login.</p>
        <div class="field">
          <label for="akun_nama">Nama</label>
          <input type="text" id="akun_nama" name="akun_nama" value="{{ old('akun_nama', $akun->name) }}" maxlength="100" autocomplete="name" required>
          @error('akun_nama', 'akun') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="akun_email">Email</label>
          <input type="email" id="akun_email" name="akun_email" value="{{ old('akun_email', $akun->email) }}" maxlength="150" autocomplete="username" required>
          @error('akun_email', 'akun') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="akun-bagian">
        <h3>Ganti password</h3>
        <p class="hint">Kosongkan bila tidak ingin mengganti password.</p>
        <div class="field">
          <label for="akun_password">Password baru</label>
          <input type="password" id="akun_password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter">
          @error('password', 'akun') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="akun_password_ulang">Ulangi password baru</label>
          <input type="password" id="akun_password_ulang" name="password_confirmation" autocomplete="new-password">
        </div>
      </div>

      <div class="akun-konfirmasi">
        <div class="field">
          <label for="akun_password_lama">Password saat ini <span class="wajib">*</span></label>
          <input type="password" id="akun_password_lama" name="current_password" autocomplete="current-password" required>
          <p class="hint">Wajib diisi untuk menyimpan perubahan apa pun.</p>
          @error('current_password', 'akun') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <button type="button" class="btn btn-gray" data-akun-close>Batal</button>
      </div>
    </form>
  </section>
</div>
