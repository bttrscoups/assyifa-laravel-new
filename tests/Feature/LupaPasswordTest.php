<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\LinkResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

// Lupa password: hanya pemilik email admin yang bisa mengganti password.
class LupaPasswordTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email' => 'admin@contoh.test']);
    }

    private function reset(string $token, string $email = 'admin@contoh.test', string $password = 'rahasia-baru')
    {
        return $this->post('/reset-password', ['token' => $token, 'email' => $email, 'password' => $password, 'password_confirmation' => $password]);
    }

    public function test_link_dikirim_hanya_ke_admin_dengan_pesan_yang_selalu_sama(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $bukanAdmin = User::factory()->create(['email' => 'biasa@contoh.test']);

        $pesan = [];
        foreach (['admin@contoh.test', 'biasa@contoh.test', 'tidak-ada@contoh.test'] as $email) {
            $this->post('/lupa-password', ['email' => $email])->assertSessionHasNoErrors();
            $pesan[] = session('success');
        }

        $this->assertCount(1, array_unique($pesan));
        Notification::assertSentToTimes($admin, LinkResetPassword::class, 1);
        Notification::assertNotSentTo($bukanAdmin, LinkResetPassword::class);
    }

    public function test_link_di_email_memakai_app_url_bukan_alamat_permintaan(): void
    {
        Notification::fake();
        config(['app.url' => 'https://sekolah.test']);
        $admin = $this->admin();

        $this->post('http://situs-palsu.test/lupa-password', ['email' => $admin->email]);

        Notification::assertSentTo($admin, LinkResetPassword::class, function ($n) use ($admin) {
            $isi = (string) $n->toMail($admin)->render();

            return str_contains($isi, 'https://sekolah.test/reset-password/') && ! str_contains($isi, 'situs-palsu');
        });
    }

    public function test_password_berganti_link_sekali_pakai_dan_sesi_lama_keluar(): void
    {
        config(['session.driver' => 'database']);
        $admin = $this->admin();
        DB::table('sessions')->insert(['id' => 'lama', 'user_id' => $admin->id, 'payload' => '', 'last_activity' => time()]);
        $token = Password::createToken($admin);

        $this->get("/reset-password/$token?email=$admin->email")->assertOk()->assertHeader('Referrer-Policy', 'same-origin');
        $this->reset($token)->assertRedirect('/login')->assertSessionHas('success');
        $this->assertTrue(Hash::check('rahasia-baru', $admin->refresh()->password));
        $this->assertDatabaseMissing('sessions', ['id' => 'lama']);

        $this->reset($token, password: 'percobaan-kedua')->assertRedirect('/lupa-password');
        $this->assertTrue(Hash::check('rahasia-baru', $admin->refresh()->password));
    }

    public function test_token_palsu_kedaluwarsa_dan_bukan_admin_ditolak(): void
    {
        $admin = $this->admin();
        $biasa = User::factory()->create(['email' => 'biasa@contoh.test']);

        $this->reset('token-palsu')->assertRedirect('/lupa-password');
        $this->reset(Password::createToken($biasa), $biasa->email)->assertRedirect('/lupa-password');

        $token = Password::createToken($admin);
        $this->travel(16)->minutes();
        $this->reset($token)->assertRedirect('/lupa-password');
        $this->assertTrue(Hash::check('password', $admin->refresh()->password));
        $this->assertTrue(Hash::check('password', $biasa->refresh()->password));
    }

    public function test_permintaan_link_dan_login_dibatasi(): void
    {
        Notification::fake();
        $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/lupa-password', ['email' => 'x@contoh.test'])->assertSessionHasNoErrors();
            $this->post('/login', ['email' => 'admin@contoh.test', 'password' => 'salah']);
        }
        $this->post('/lupa-password', ['email' => 'x@contoh.test'])->assertSessionHasErrors('email');

        // password benar pun ditahan sampai 5 menit berlalu
        $this->post('/login', ['email' => 'admin@contoh.test', 'password' => 'password']);
        $this->assertGuest();
        $this->travel(6)->minutes();
        $this->post('/login', ['email' => 'admin@contoh.test', 'password' => 'password']);
        $this->assertAuthenticated();
    }
}
