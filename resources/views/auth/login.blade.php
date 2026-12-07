<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin | PAUD/TK AS-SYIFA</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo-tk.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
  <div class="login-box">
    <div class="card">
      <img class="logo" src="{{ asset('assets/logo-tk.png') }}" alt="Logo TK As-Syifa">
      <h1>Login Admin</h1>
      <p class="sub">PAUD/TK AS-SYIFA Kramat Jati</p>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya </label>
        </div>
        <button type="submit" class="btn">Masuk</button>
      </form>
    </div>
    <a href="{{ route('home') }}" class="back">&larr; Kembali ke website</a>
  </div>
</body>
</html>
