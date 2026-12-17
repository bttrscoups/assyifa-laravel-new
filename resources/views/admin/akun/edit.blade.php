@extends('layouts.admin')

@section('title', 'Akun Saya')
@section('heading', 'Akun Saya')

@section('content')
  <section class="panel akun-panel">
    <div class="panel-head">
      <h2>Ubah Email dan Password Admin</h2>
    </div>

    <form method="POST" action="{{ route('admin.akun.update') }}" class="akun-form"
          data-confirm data-confirm-message="Simpan perubahan akun admin?">
      @csrf
      @method('PUT')

      <div class="akun-kolom">
      <div class="akun-bagian">
        <h3>Data akun</h3>
        <div class="field">
          <label for="name">Nama</label>
          <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required>
          @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="email">Email (dipakai untuk login)</label>
          <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="150" required>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="akun-bagian">
        <h3>Ganti password</h3>
        <p class="hint">Kosongkan bila tidak ingin mengganti password.</p>
        <div class="field">
          <label for="password">Password baru</label>
          <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter">
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="password_confirmation">Ulangi password baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
        </div>
      </div>
      </div>

      <div class="akun-bagian akun-konfirmasi">
        <div class="field">
          <label for="password_lama">Password saat ini <span class="wajib">*</span></label>
          <input type="password" id="password_lama" name="password_lama" autocomplete="current-password" required>
          <p class="hint">Wajib diisi untuk menyimpan perubahan apa pun.</p>
          @error('password_lama') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn">Simpan Perubahan</button>
      </div>
    </form>
  </section>

  @include('admin.partials.confirm')
@endsection
