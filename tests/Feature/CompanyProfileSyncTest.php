<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminSesiAktif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Memastikan apa yang disimpan admin benar-benar tampil di website company profile.
class CompanyProfileSyncTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        // Sesi admin dianggap baru saja aktif, sama seperti setelah login (lihat middleware AdminSesiAktif)
        $this->withSession([AdminSesiAktif::KUNCI => now()->timestamp]);

        return User::factory()->create(['role' => 'admin']);
    }

    public function test_beranda_tetap_tampil_saat_data_admin_masih_kosong(): void
    {
        // Data lama dipindahkan ke database oleh migrasi, jadi langsung tampil dan bisa diubah admin.
        $this->get('/')->assertOk()->assertSee('Lebih dari 17 tahun');
        $this->get('/program/kelas')->assertOk()->assertSee('Teenager');
        $this->get('/program/metode')->assertOk()->assertSee('Pembelajaran Tematik');
        $this->get('/fasilitas')->assertOk()->assertSee('Perosotan di halaman depan')->assertSee('assets/foto-2.jpg', false);
    }

    public function test_profil_sekolah_dari_admin_tampil_di_halaman_profil(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/admin/profil', [
            'nama_kepala_sekolah' => 'Ibu Siti Aminah',
            'deskripsi' => 'Deskripsi profil baru dari admin.',
            'tujuan' => "Tujuan baru satu\nTujuan baru dua",
            'sambutan_kepala_sekolah' => 'Selamat datang di sekolah kami.',
            'sejarah' => "Berdiri tahun 2009.\nTumbuh bersama masyarakat.",
            'visi' => 'Visi uji dari admin',
            'misi' => "1. Misi pertama uji\n2. Misi kedua uji",
            'foto_kepala_sekolah' => UploadedFile::fake()->image('kepsek.jpg'),
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('Deskripsi profil baru dari admin.')->assertSee('Sambutan Kepala Sekolah');
        $this->get('/profil')->assertOk()->assertSee('Deskripsi profil baru dari admin.');
        $this->get('/profil/sambutan')->assertOk()
            ->assertSee('Ibu Siti Aminah')
            ->assertSee('Selamat datang di sekolah kami.')
            ->assertSee('storage/profil/', false);
        $this->get('/profil/sejarah')->assertOk()
            ->assertSee('Berdiri tahun 2009.')
            ->assertSee('Tumbuh bersama masyarakat.');
        $this->get('/profil/visi-misi')->assertOk()
            ->assertSee('Tujuan baru dua')
            ->assertSee('Visi uji dari admin')
            ->assertSee('<li>Misi pertama uji</li>', false)   // penomoran "1." dibuang, tidak dobel
            ->assertSee('<li>Misi kedua uji</li>', false);
    }

    public function test_admin_mengubah_data_lama_profil_menjadi_data_baru(): void
    {
        $this->get('/profil/visi-misi')->assertSee('Menjadi lembaga PAUD yang dipercaya');
        $this->get('/profil/sejarah')->assertSee('PAUD AS - SYIFA berdiri sebagai kelanjutan');

        $this->actingAs($this->admin())->put('/admin/profil/1', [
            'nama_kepala_sekolah' => 'Baru',
            'visi' => 'Visi baru sekali',
            'sejarah' => "2024 | Gedung baru dibuka\nTumbuh lagi",
            'misi' => 'Misi tunggal baru',
        ])->assertRedirect();

        $this->get('/profil/sejarah')->assertOk()
            ->assertSee('<b>2024</b>', false)->assertSee('Gedung baru dibuka')->assertSee('Tumbuh lagi')
            ->assertDontSee('PAUD AS - SYIFA berdiri sebagai kelanjutan');
        $this->get('/')->assertSee('Sejak 2024');
        $this->get('/profil/visi-misi')->assertOk()
            ->assertSee('Visi baru sekali')->assertSee('Misi tunggal baru')
            ->assertDontSee('Menjadi lembaga PAUD yang dipercaya')
            ->assertDontSee('Menyelenggarakan pembelajaran bermain sambil belajar');
    }

    public function test_program_lama_diubah_dan_program_baru_ditambah(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put('/admin/program/1', [
            'nama_program' => 'Kelas Tunas', 'usia' => '3 – 4 th', 'deskripsi' => 'Deskripsi kelas baru',
        ])->assertRedirect();
        $this->actingAs($admin)->put('/admin/program/4', [
            'nama_program' => 'Belajar Alam', 'metode_pembelajaran' => 'Belajar langsung di kebun',
        ])->assertRedirect();
        $this->actingAs($admin)->post('/admin/program', [
            'nama_program' => 'Kelas Pelangi', 'deskripsi' => 'Untuk usia 4 tahun',
        ]);

        $this->get('/program/metode')->assertOk()
            ->assertSee('Belajar Alam')->assertSee('Belajar langsung di kebun')
            ->assertDontSee('Pembelajaran Tematik');
        $this->get('/program/kelas')->assertOk()
            ->assertSee('Kelas Tunas')->assertSee('3 – 4 th')->assertSee('Deskripsi kelas baru')
            ->assertSee('Kelas Pelangi')->assertSee('Untuk usia 4 tahun')
            ->assertDontSee('Teenager')
            ->assertSee('Pre Kindy');   // yang tidak diubah tetap
    }

    public function test_tenaga_pengajar_lama_diganti_dan_baru_ditambah(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put('/admin/pengajar/1', ['kelompok' => 'Kindy', 'nama_pengajar' => 'Bu Sari', 'jabatan' => 'Guru kelas']);
        $this->actingAs($admin)->post('/admin/pengajar', ['kelompok' => 'Kindy', 'nama_pengajar' => 'Bu Rina Wijaya', 'jabatan' => 'Guru pendamping']);

        $this->get('/profil/guru')->assertOk()->assertSee('Bu Sari')->assertSee('Bu Rina Wijaya')->assertDontSee('Guru Kelas 1')->assertSee('Guru Kelas 2');
    }

    public function test_kontak_lama_diganti_data_baru_dan_tombol_whatsapp(): void
    {
        $this->get('/kontak')->assertSee('Jl. Raya Bogor KM 20 No 38')->assertSee('paud.assyifa.kramatjati@gmail.com')->assertSee('tel:+622122043259', false);

        $this->actingAs($this->admin())->put('/admin/kontak/1', [
            'jam_operasional' => 'Senin-Jumat 07.30-11.00',
            'alamat' => 'Jl. Contoh Baru No 1',
            'telepon' => '021 555 1234',
            'nomor_whatsapp' => '0812-3456-7890',
            'email' => 'baru@assyifa.test',
            'instagram' => '@ig_baru',
            'tautan_peta' => 'https://maps.google.com/maps?q=Contoh',
        ])->assertRedirect();

        $this->get('/kontak')->assertOk()
            ->assertSee('Jl. Contoh Baru No 1')
            ->assertSee('Senin-Jumat 07.30-11.00')
            ->assertSee('tel:+62215551234', false)
            ->assertSee('https://wa.me/6281234567890', false)   // 08... -> 62...
            ->assertSee('baru@assyifa.test')
            ->assertSee('instagram.com/ig_baru/', false)
            ->assertSee('maps.google.com/maps?q=Contoh&amp;output=embed', false)
            ->assertDontSee('Jl. Raya Bogor KM 20 No 38')       // data lama sudah tergantikan
            ->assertDontSee('paud.assyifa.kramatjati@gmail.com')
            ->assertDontSee('paud_assyifa.kramat')
            ->assertDontSee('628XXXXXXXXXX');

        // tombol WhatsApp melayang di halaman lain juga memakai nomor admin
        $this->get('/galeri')->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_tombol_melayang_tetap_tampil_walau_nomor_whatsapp_belum_diisi(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('fab-wa', false)      // tombol tetap ada, mengarah ke halaman Kontak
            ->assertSee(route('kontak'), false)
            ->assertDontSee('wa.me');
    }

    public function test_fasilitas_dari_admin_tampil_dengan_foto(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post('/admin/fasilitas', [
            'nama_fasilitas' => 'Kolam Bola',
            'deskripsi' => 'Kolam bola untuk anak',
            'foto' => UploadedFile::fake()->image('kolam.jpg'),
        ]);
        $this->actingAs($this->admin())->post('/admin/fasilitas', ['nama_fasilitas' => 'Ruang Baca']);

        $this->get('/fasilitas')->assertOk()
            ->assertSee('Kolam Bola')
            ->assertSee('Kolam bola untuk anak')
            ->assertSee('storage/fasilitas/', false)
            ->assertSee('Ruang Baca');                // tanpa foto tetap tampil
    }

    public function test_fasilitas_lama_bisa_diganti_foto_dan_namanya(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->put('/admin/fasilitas/1', [
            'nama_fasilitas' => 'Taman Baru',
            'foto' => UploadedFile::fake()->image('taman.jpg'),
        ])->assertRedirect();

        $this->get('/fasilitas')->assertOk()
            ->assertSee('Taman Baru')->assertSee('storage/fasilitas/', false)
            ->assertDontSee('Perosotan di halaman depan')
            ->assertSee('Ayunan dan komedi putar');
    }

    public function test_galeri_kegiatan_dari_admin_tampil(): void
    {
        $this->actingAs($this->admin())->post('/admin/kegiatan', [
            'judul' => 'Outing Class Kebun Binatang', 'tanggal' => '2026-11-20', 'deskripsi' => 'Seru sekali',
        ]);

        $this->get('/galeri')->assertOk()->assertSee('Outing Class Kebun Binatang');
        $this->get('/galeri/1')->assertOk()->assertSee('Seru sekali');
    }

    public function test_foto_unggahan_bisa_dibuka_walau_symlink_storage_belum_dibuat(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('fasilitas/tes.jpg', 'isi-gambar');

        $this->get('/storage/fasilitas/tes.jpg')->assertOk();
        $this->get('/storage/tidak-ada.jpg')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }

    public function test_setiap_menu_punya_halaman_sendiri(): void
    {
        $halaman = [
            '/profil' => 'Tentang Kami', '/profil/sejarah' => 'Sejarah', '/profil/visi-misi' => 'Visi &amp; Misi',
            '/program/kelas' => 'Kelas', '/program/metode' => 'Metode Pembelajaran', '/profil/guru' => 'Guru',
            '/fasilitas' => 'Fasilitas', '/galeri' => 'Galeri Kegiatan', '/kontak' => 'Kontak Kami',
        ];

        foreach ($halaman as $url => $judul) {
            $this->get($url)->assertOk()->assertSee("<h1>{$judul}</h1>", false);
        }

        $this->get('/program')->assertRedirect('/program/kelas');
        $this->get('/program/guru')->assertRedirect('/profil/guru');
    }

    public function test_halaman_sambutan_disembunyikan_selama_belum_diisi(): void
    {
        $this->get('/profil')->assertDontSee('Sambutan Kepala Sekolah');
        $this->get('/profil/sambutan')->assertRedirect('/profil');
    }
}
