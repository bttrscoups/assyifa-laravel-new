<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Menambahkan berita kegiatan Cooking Class dan Market Day ke halaman Galeri.
 * Jalankan: php artisan db:seed --class=GaleriKegiatanSeeder
 * Aman dijalankan berulang: berita dengan judul yang sama tidak dibuat dua kali.
 * Tanggal, judul, dan deskripsi bisa diubah kapan saja lewat Admin → Galeri Kegiatan.
 */
class GaleriKegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $idAdmin = User::query()->where('role', 'admin')->value('id');
        $lokasi = 'PAUD/TK AS-SYIFA Kramat Jati';

        $berita = [
            [
                'judul' => 'Cooking Class: Anak-anak Belajar Membuat Puding Cokelat',
                'tanggal' => '2026-12-08',
                'foto' => 'cooking-class-membuat-puding.jpg',
                'deskripsi' => "Anak-anak PAUD/TK AS-SYIFA mengikuti kegiatan cooking class membuat puding cokelat. Dengan celemek dan topi koki merah, mereka bergiliran mengaduk adonan puding di dalam panci, sementara ibu guru mendampingi dan menjelaskan setiap langkahnya.\n\nMelalui kegiatan ini anak-anak belajar mengenal bahan makanan, menakar, dan mengikuti urutan langkah memasak. Kegiatan ini juga melatih kesabaran, kerja sama, serta keterampilan motorik halus anak saat mengaduk dan menuang adonan.",
            ],
            [
                'judul' => 'Puding Cokelat Hasil Karya Anak-anak',
                'tanggal' => '2026-12-08',
                'foto' => 'cooking-class-hasil-puding.jpg',
                'deskripsi' => "Setelah adonan matang, puding cokelat dituang ke dalam cup-cup kecil dan disusun di atas nampan. Anak-anak bersama ibu guru berfoto di depan hasil karya mereka dengan wajah gembira.\n\nPuding yang sudah jadi kemudian dinikmati bersama. Kegiatan ini mengajarkan anak bahwa makanan yang lezat lahir dari proses, ketelitian, dan kerja sama, sekaligus menumbuhkan rasa bangga atas hasil usaha sendiri.",
            ],
            [
                'judul' => 'Market Day: Belajar Berjualan Sambil Mengenal Budaya Nusantara',
                'tanggal' => '2026-12-08',
                'foto' => 'market-day-kostum-papua.jpg',
                'deskripsi' => "Dalam kegiatan Market Day, setiap kelompok menghias stan dan mengenakan pakaian adat dari daerah yang berbeda. Salah satu kelompok tampil dengan kostum khas Papua: rok rumbai, ikat kepala bermotif, kalung, gelang, dan riasan wajah, lengkap dengan stan beratap daun kering.\n\nMarket Day mengajak anak belajar berjualan secara langsung, mulai dari menawarkan dagangan hingga menerima pembayaran. Lewat kostum dan tema daerah, anak-anak juga diperkenalkan pada keberagaman budaya Indonesia dengan cara yang menyenangkan.",
            ],
            [
                'judul' => 'Market Day Kelompok 7: Warung Betawi DKI Jakarta',
                'tanggal' => '2026-12-08',
                'foto' => 'market-day-warung-betawi.jpg',
                'deskripsi' => "Kelompok 7 mengangkat tema DKI Jakarta dengan stan \"Warung Betawi\". Stan dihias meriah dengan rumbai warna-warni, bendera bertuliskan Market Day, papan \"Ayo Jajan\" dan \"Ayok Mampir\", serta spanduk bergambar ondel-ondel.\n\nAnak-anak menjual jajanan khas Betawi: ongol-ongol seharga Rp3.000, dadar gulung Rp2.000, dan selendang mayang Rp5.000. Dengan didampingi orang tua, mereka belajar menyapa pembeli, mengenal nilai uang, dan bertanggung jawab atas dagangannya.",
            ],
        ];

        foreach ($berita as $b) {
            if (Kegiatan::query()->where('judul', $b['judul'])->exists()) {
                $this->command?->line("Lewati (sudah ada): {$b['judul']}");
                continue;
            }

            $sumber = __DIR__.'/foto-galeri/'.$b['foto'];
            $path = 'kegiatan/'.$b['foto'];
            Storage::disk('public')->put($path, file_get_contents($sumber));

            Kegiatan::create([
                'id_admin' => $idAdmin,
                'judul' => $b['judul'],
                'deskripsi' => $b['deskripsi'],
                'tanggal' => $b['tanggal'],
                'lokasi' => $lokasi,
                'foto' => $path,
            ]);

            $this->command?->info("Ditambahkan: {$b['judul']}");
        }
    }
}
