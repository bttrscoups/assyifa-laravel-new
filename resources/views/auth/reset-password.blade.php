<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Password Baru | PAUD/TK AS-SYIFA</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo-tk.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ @filemtime(public_path('css/admin.css')) }}">
</head>
<body class="login-page">
  <div class="login-box">
    <div class="card">
      <img class="logo" src="{{ asset('assets/logo-tk.png') }}" alt="Logo TK As-Syifa">
      <h1>Buat Password Baru</h1>
      <p class="sub">{{ $email }}</p>

      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">
        <div class="field">
          <label for="password">Password baru</label>
          <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required autofocus>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="password_confirmation">Ulangi password baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        </div>
        @error('email') <div class="alert alert-error">Link tidak valid. Silakan minta link baru.</div> @enderror
        <button type="submit" class="btn">Simpan Password</button>
      </form>
    </div>
    <a href="{{ route('login') }}" class="back">&larr; Kembali ke login</a>
  </div>
</body>
</html>
