<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as AturanPassword;
use Illuminate\View\View;

// Use case: Lupa Password — link ganti password hanya dikirim ke email admin yang terdaftar.
// Pengamanan: link acak sekali pakai & berlaku 15 menit (config auth.passwords), token disimpan ter-hash,
// percobaan dibatasi per perangkat, dan halaman tidak pernah memberi tahu apakah sebuah email terdaftar.
class LupaPasswordController extends Controller
{
    private const MAKS_PERCOBAAN = 5;

    private const JEDA_DETIK = 15 * 60;

    public function show(): View
    {
        return view('auth.lupa-password');
    }

    public function kirim(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:150']], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        if ($tunggu = $this->terlaluSering('lupa-password|'.$request->ip())) {
            return back()->withErrors(['email' => $tunggu])->onlyInput('email');
        }

        // Dikirim setelah halaman tampil, supaya lama prosesnya tidak membocorkan email mana yang terdaftar
        defer(fn () => Password::sendResetLink(['email' => $data['email'], 'role' => 'admin']));

        return back()->with('success', 'Jika email tersebut terdaftar sebagai admin, link untuk mengganti password sudah dikirim. Periksa kotak masuk dan folder spam. Link berlaku 15 menit.');
    }

    public function formReset(Request $request, string $token): Response
    {
        // Token ada di alamat halaman: jangan disimpan cache dan jangan dikirim ke situs lain (mis. Google Fonts)
        return response()->view('auth.reset-password', ['token' => $token, 'email' => $request->string('email')])
            ->header('Referrer-Policy', 'same-origin')
            ->header('Cache-Control', 'no-store, private');
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', AturanPassword::min(8)],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        if ($tunggu = $this->terlaluSering('reset-password|'.$request->ip())) {
            return back()->withErrors(['password' => $tunggu]);
        }

        $status = Password::reset($data + ['role' => 'admin'], function (User $user, string $password) {
            $user->password = $password;
            $user->remember_token = Str::random(60); // "Ingat saya" di semua perangkat tidak berlaku lagi
            $user->save();

            // Keluarkan semua perangkat yang masih login memakai password lama
            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)->delete();
            }
        });

        if ($status !== Password::PASSWORD_RESET) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link sudah tidak berlaku atau sudah pernah dipakai. Silakan minta link baru.']);
        }

        return redirect()->route('login')->with('success', 'Password berhasil diganti. Silakan login dengan password baru.');
    }

    // Mengembalikan pesan bila percobaan sudah melewati batas, atau null bila masih boleh
    private function terlaluSering(string $kunci): ?string
    {
        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            return 'Terlalu banyak percobaan. Coba lagi dalam '.ceil(RateLimiter::availableIn($kunci) / 60).' menit.';
        }
        RateLimiter::hit($kunci, self::JEDA_DETIK);

        return null;
    }
}
