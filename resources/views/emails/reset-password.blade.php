<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#fffaf2;font-family:Arial,sans-serif;color:#2a2230;line-height:1.6">
  <div style="max-width:480px;margin:auto;background:#ffffff;border:1px solid #eadfd0;border-radius:12px;padding:24px">
    <h2 style="margin:0 0 12px;color:#5f1320">Ganti password admin</h2>
    <p>Halo {{ $nama }},</p>
    <p>Ada permintaan untuk mengganti password admin website PAUD/TK AS-SYIFA. Klik tombol ini untuk membuat password baru:</p>
    <p style="text-align:center;margin:24px 0">
      <a href="{{ $link }}" style="background:#8a1f2d;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 24px;border-radius:999px;display:inline-block">Ganti Password</a>
    </p>
    <p>Link berlaku {{ $menit }} menit dan hanya bisa dipakai satu kali. Jangan teruskan email ini kepada siapa pun.</p>
    <p>Jika Anda tidak memintanya, abaikan email ini. Password Anda tidak berubah.</p>
    <p style="font-size:12px;color:#6b6272;word-break:break-all">Jika tombol tidak bisa diklik, salin alamat ini ke browser:<br>{{ $link }}</p>
  </div>
</body>
</html>
