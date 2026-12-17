<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password | PAUD/TK AS-SYIFA</title>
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
      <h1>Lupa Password</h1>
      <p class="sub">Masukkan email admin. Link untuk membuat password baru akan dikirim ke email tersebut.</p>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="username" required autofocus>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn">Kirim Link</button>
      </form>
    </div>
    <a href="{{ route('login') }}" class="back">&larr; Kembali ke login</a>
  </div>
</body>
</html>
