<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminSesiAktif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Popup "Akun Saya": admin mengubah nama, email, dan password miliknya sendiri.
class AkunSayaTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(): User
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'lama@assyifa.test']);
        $this->actingAs($admin)->withSession([AdminSesiAktif::KUNCI => now()->timestamp])->from('/admin/kontak');

        return $admin;
    }

    private function isian(array $ubah = []): array
    {
        return $ubah + ['akun_nama' => 'Nama Baru', 'akun_email' => 'baru@assyifa.test', 'current_password' => 'password'];
    }

    public function test_popup_tersedia_di_semua_halaman_admin(): void
    {
        $this->masuk();
        foreach (['profil', 'fasilitas', 'program', 'kegiatan', 'kontak'] as $halaman) {
            $this->get('/admin/'.$halaman)->assertOk()->assertSee('id="akunModal"', false)->assertSee('lama@assyifa.test');
        }
    }

    public function test_nama_dan_email_berubah_tanpa_mengganti_password(): void
    {
        $admin = $this->masuk();
        $this->put('/admin/akun', $this->isian())->assertRedirect('/admin/kontak')->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame(['Nama Baru', 'baru@assyifa.test'], [$admin->name, $admin->email]);
        $this->assertTrue(Hash::check('password', $admin->password));
    }

    public function test_password_berganti(): void
    {
        $admin = $this->masuk();
        $this->put('/admin/akun', $this->isian(['password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru']))
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('rahasia-baru', $admin->refresh()->password));
    }

    public function test_isian_salah_ditolak_dan_popup_terbuka_lagi(): void
    {
        $admin = $this->masuk();
        User::factory()->create(['email' => 'dipakai@assyifa.test']);

        $this->put('/admin/akun', $this->isian(['current_password' => 'salah']))->assertSessionHasErrorsIn('akun', 'current_password');
        $this->put('/admin/akun', $this->isian(['akun_email' => 'dipakai@assyifa.test']))->assertSessionHasErrorsIn('akun', 'akun_email');
        $this->put('/admin/akun', $this->isian(['password' => 'rahasia-baru', 'password_confirmation' => 'beda']))->assertSessionHasErrorsIn('akun', 'password');

        // hanya popup akun yang terbuka, form kontak di halaman yang sama tidak ikut terbuka
        $html = $this->followingRedirects()
            ->put('/admin/akun', $this->isian(['password' => 'rahasia-baru', 'password_confirmation' => 'beda']))
            ->assertSee('Konfirmasi password baru tidak sama.')->getContent();
        $this->assertSame(1, substr_count($html, 'class="modal open"'));
        $this->assertSame('lama@assyifa.test', $admin->refresh()->email);
    }

    public function test_tamu_tidak_bisa_mengubah_akun(): void
    {
        $this->put('/admin/akun', $this->isian())->assertRedirect('/login');
    }
}
