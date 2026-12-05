<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Memindahkan konten lama website (yang sebelumnya tertulis di kode halaman) ke database,
// supaya admin bisa mengubahnya menjadi data baru. Data hanya diisi bila tabelnya masih kosong.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('foto_kepala_sekolah');
            $table->text('tujuan')->nullable()->after('misi');
        });
        Schema::table('program_sekolah', function (Blueprint $table) {
            $table->string('usia', 50)->nullable()->after('nama_program');
        });
        Schema::table('kontak_lokasi', function (Blueprint $table) {
            $table->string('telepon', 30)->nullable()->after('alamat');
        });

        $now = now();

        if (! DB::table('profil_sekolah')->exists()) {
            DB::table('profil_sekolah')->insert([
                'nama_kepala_sekolah' => '-',
                'deskripsi' => implode("\n", [
                    'PAUD/TK AS - SYIFA adalah lembaga pendidikan anak usia dini yang berdiri sejak tahun 2009 dan berada di bawah naungan yayasan yang sama dengan PKBM AS-SYIFA. Selama lebih dari 17 tahun, kami hadir untuk mendampingi anak-anak di lingkungan sekitar menjalani tahun-tahun pertama mereka bersekolah dengan rasa senang dan percaya diri.',
                    'Saat ini PAUD AS- SYIFA dibimbing oleh 5 tenaga pendidik berlatar belakang S-1. Jumlah siswa kami sebanyak 46 anak yang terbagi ke dalam beberapa kelas sesuai tahap usia.',
                ]),
                'sejarah' => implode("\n", [
                    '2009 | PAUD AS - SYIFA berdiri sebagai kelanjutan dari PKBM AS - SYIFA yang telah lebih dulu hadir. Saat itu lembaga PAUD di lingkungan sekitar masih sangat terbatas, sehingga atas permintaan masyarakat, As-Syifa membuka layanan PAUD yang sebenarnya sudah direncanakan sejak awal secara bertahap.',
                    'Hingga kini | Berkomitmen menghadirkan pendidikan berkualitas dengan biaya terjangkau, termasuk bagi keluarga pendatang dan keluarga menengah ke bawah. Kepercayaan orang tua terus tumbuh dan menyebar dari mulut ke mulut.',
                ]),
                'visi' => 'Menjadi lembaga PAUD yang dipercaya masyarakat dan menghadirkan pendidikan anak usia dini yang berkualitas serta terjangkau bagi semua kalangan.',
                'misi' => implode("\n", [
                    'Menyelenggarakan pembelajaran bermain sambil belajar yang menyenangkan melalui pendekatan tematik.',
                    'Menyediakan pendidikan berkualitas dengan tenaga pendidik yang kompeten dan biaya yang terjangkau.',
                    'Mempersiapkan anak agar siap memasuki jenjang sekolah dasar.',
                    'Menyelenggarakan layanan yang inklusif dan bekerja sama dengan tenaga kesehatan setempat.',
                    'Mengenalkan keterampilan digital kepada anak dan memanfaatkannya untuk berkomunikasi dengan orang tua.',
                    'Menjaga kepercayaan masyarakat melalui layanan dan komunikasi yang terbuka.',
                    'Mengembangkan program ekstrakurikuler melalui kerja sama dengan mitra, seperti bahasa Inggris, sempoa, dan melukis.',
                ]),
                'tujuan' => implode("\n", [
                    'Memberikan manfaat bagi lingkungan sekitar melalui pendidikan yang dapat dijangkau semua kalangan.',
                    'Memberikan kualitas pembelajaran setara TK dengan biaya yang terjangkau.',
                    'Membangun dan menjaga kepercayaan orang tua serta masyarakat.',
                    'Mempersiapkan anak secara akademik dan sosial sebelum memasuki sekolah dasar.',
                    'Memperluas program pengembangan anak melalui kemitraan ekstrakurikuler.',
                ]),
                'tanggal_diperbarui' => $now,
            ]);
        }

        if (! DB::table('program_sekolah')->exists()) {
            $kelas = [
                ['Teenager', '3,5 – 4,5 th', 'Pengenalan lingkungan sekolah dan kegiatan dasar.'],
                ['Pre Kindy', '4,5 – 5,5 th', 'Penguatan kemampuan dasar dan kemandirian.'],
                ['Kindy A & Kindy B', '5,5 – 7 th', 'Setara TK B, persiapan masuk sekolah dasar.'],
            ];
            $metode = [
                ['Pembelajaran Tematik', 'Mengikuti tema kegiatan yang dekat dengan keseharian anak.'],
                ['Tanpa Moving Class', 'Anak belajar dengan nyaman di kelasnya sendiri.'],
                ['Sesuai Kemampuan Anak', 'Menyesuaikan kemampuan masing-masing anak.'],
                ['Keterampilan Digital', 'Pengenalan keterampilan digital sejak dini.'],
                ['Bermain Sambil Belajar', 'Prinsip utama dalam setiap kegiatan.'],
                ['Layanan Inklusif', 'Terbuka bagi semua anak.'],
            ];
            foreach ($kelas as [$nama, $usia, $desk]) {
                DB::table('program_sekolah')->insert(['nama_program' => $nama, 'usia' => $usia, 'deskripsi' => $desk, 'tanggal_diperbarui' => $now]);
            }
            foreach ($metode as [$nama, $desk]) {
                DB::table('program_sekolah')->insert(['nama_program' => $nama, 'metode_pembelajaran' => $desk, 'tanggal_diperbarui' => $now]);
            }
        }

        if (! DB::table('tenaga_pengajar')->exists()) {
            // Guru bawaan masih berupa contoh; admin tinggal mengubah nama dan fotonya.
            foreach (range(1, 5) as $n) {
                DB::table('tenaga_pengajar')->insert(['kelompok' => 'Kindy', 'nama_pengajar' => 'Guru Kelas '.$n, 'jabatan' => 'Guru kelas', 'tanggal_diperbarui' => $now]);
            }
        }

        if (! DB::table('fasilitas')->exists()) {
            foreach ([
                ['Perosotan di halaman depan', 'assets/foto-2.jpg'],
                ['Ayunan dan komedi putar', 'assets/foto-4.jpg'],
                ['Gerbang depan sekolah', 'assets/foto-3.jpg'],
                ['Perosotan warna-warni dekat gerbang', 'assets/foto-5.jpg'],
            ] as [$nama, $foto]) {
                DB::table('fasilitas')->insert(['nama_fasilitas' => $nama, 'foto' => $foto, 'tanggal_diperbarui' => $now]);
            }
        }

        if (! DB::table('kontak_lokasi')->exists()) {
            DB::table('kontak_lokasi')->insert([
                'alamat' => 'Jl. Raya Bogor KM 20 No 38 RT.017/011, Kel./Kec. Kramatjati, Jakarta Timur 13510',
                'email' => 'paud.assyifa.kramatjati@gmail.com',
                'instagram' => 'paud_assyifa.kramat',
                'tanggal_diperbarui' => $now,
            ]);
        }
        // Telepon sebelumnya tertulis di halaman; sekarang disimpan agar bisa diubah admin.
        DB::table('kontak_lokasi')->whereNull('telepon')->update(['telepon' => '(021) 22043259']);
    }

    public function down(): void
    {
        Schema::table('profil_sekolah', fn (Blueprint $t) => $t->dropColumn(['deskripsi', 'tujuan']));
        Schema::table('program_sekolah', fn (Blueprint $t) => $t->dropColumn('usia'));
        Schema::table('kontak_lokasi', fn (Blueprint $t) => $t->dropColumn('telepon'));
    }
};
