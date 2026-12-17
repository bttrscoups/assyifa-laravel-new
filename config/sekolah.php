<?php

/*
|--------------------------------------------------------------------------
| Isi halaman: Kenapa As-Syifa, Testimoni, dan logo kerja sama
|--------------------------------------------------------------------------
| Ubah teks di antara tanda kutip, simpan, lalu muat ulang halaman.
| Foto (opsional): taruh di folder public/assets, lalu tulis nama filenya, misalnya 'melukis.jpg'.
*/

return [

    // ikon yang tersedia: sekolah, guru, hati, main, biaya, siap
    'kenapa' => [
        ['ikon' => 'sekolah', 'judul' => 'Berpengalaman sejak 2009', 'isi' => 'Lebih dari 17 tahun mendampingi anak-anak Kramat Jati di tahun-tahun pertama mereka bersekolah.'],
        ['ikon' => 'guru', 'judul' => 'Guru berlatar belakang S-1', 'isi' => 'Anak dibimbing oleh tenaga pendidik yang memahami tahap tumbuh kembangnya.'],
        ['ikon' => 'hati', 'judul' => 'Akhlak ditanamkan sejak dini', 'isi' => 'Nilai agama, kemandirian, dan kepedulian dibiasakan dalam kegiatan sehari-hari.'],
        ['ikon' => 'main', 'judul' => 'Bermain sambil belajar', 'isi' => 'Pembelajaran disusun lewat tema yang dekat dengan keseharian anak, sehingga terasa menyenangkan.'],
        ['ikon' => 'biaya', 'judul' => 'Biaya terjangkau', 'isi' => 'Kualitas pembelajaran setara TK yang tetap dapat dijangkau semua kalangan.'],
        ['ikon' => 'siap', 'judul' => 'Siap masuk sekolah dasar', 'isi' => 'Anak dipersiapkan secara akademik dan sosial sebelum melanjutkan ke SD.'],
    ],

    // ikon yang tersedia: bahasa, sempoa, lukis, bintang
    'eskul' => [
        ['nama' => 'Bahasa Inggris', 'isi' => 'Mengenal kosakata dan ungkapan sederhana dalam bahasa Inggris.', 'ikon' => 'bahasa', 'jadwal' => '', 'foto' => ''],
        ['nama' => 'Sempoa', 'isi' => 'Belajar berhitung dengan alat bantu sempoa.', 'ikon' => 'sempoa', 'jadwal' => '', 'foto' => ''],
        ['nama' => 'Melukis', 'isi' => 'Menuangkan imajinasi lewat warna dan gambar.', 'ikon' => 'lukis', 'jadwal' => '', 'foto' => ''],
    ],

    // Isi hanya dengan testimoni ASLI yang sudah diizinkan orang tuanya.
    // Selama kosong, halaman Testimoni dan bagiannya di beranda tidak ditampilkan.
    // Contoh penulisan (hapus tanda // di depannya):
    'testimoni' => [
        // ['nama' => 'Nama orang tua', 'keterangan' => 'Orang tua siswa Kindy A', 'isi' => 'Tulis testimoninya di sini.'],
    ],

    // Kerja sama: logo berjalan di Beranda, di atas kotak ajakan mendaftar.
    // 1) Taruh file logo di folder public/assets/mitra (PNG latar transparan paling bagus).
    // 2) Tulis nama mitra dan nama filenya di bawah ini. Bila logo dikosongkan, yang tampil nama mitranya.
    // Selama kosong, bagian ini tidak muncul di website.
    // SEMENTARA: lima baris di bawah ini masih logo contoh, ganti dengan mitra yang asli.
    'mitra' => [
        ['nama' => 'Mitra 1', 'logo' => 'mitra1.png'],
        ['nama' => 'Mitra 2', 'logo' => 'mitra2.png'],
        ['nama' => 'Mitra 3', 'logo' => 'mitra3.png'],
        ['nama' => 'Mitra 4', 'logo' => 'mitra4.png'],
        ['nama' => 'Mitra 5', 'logo' => 'mitra5.png'],
    ],

];
