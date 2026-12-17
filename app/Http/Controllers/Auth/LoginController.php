<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    // Use case: Login
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cegah tebak-tebakan password: 5 kali salah, login dari perangkat itu ditahan 5 menit
        $kunci = 'login|'.Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $menit = ceil(RateLimiter::availableIn($kunci) / 60);

            return back()->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$menit} menit."])->onlyInput('email');
        }

        // "Ingat saya": admin tetap login walau browser ditutup, dibatasi beberapa hari (config session.admin_ingat_hari).
        // Tanpa centang: begitu browser ditutup admin wajib login ulang.
        $ingat = $request->boolean('remember');
        $menitIngat = 60 * 24 * (int) config('session.admin_ingat_hari', 7);
        Auth::guard()->setRememberDuration($menitIngat);

        if (Auth::attempt($credentials, $ingat)) {
            if (! $request->user()->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['email' => 'Akun ini bukan admin.'])->onlyInput('email');
            }

            RateLimiter::clear($kunci);
            $request->session()->regenerate();
            $request->session()->put(\App\Http\Middleware\AdminSesiAktif::KUNCI, now()->timestamp);

            // Batas "Ingat saya" disimpan di cookie terenkripsi dan dicek di server (AdminSesiAktif).
            $cookieIngat = $ingat
                ? cookie(\App\Http\Middleware\AdminSesiAktif::COOKIE_INGAT, (string) now()->addMinutes($menitIngat)->timestamp, $menitIngat)
                : cookie()->forget(\App\Http\Middleware\AdminSesiAktif::COOKIE_INGAT);

            return redirect()->intended(route('admin.kegiatan.index'))
                ->with('success', 'Selamat datang, '.$request->user()->name.'!')
                ->withCookie($cookieIngat);
        }

        RateLimiter::hit($kunci, 5 * 60);

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    // Use case: Logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.')
            ->withCookie(cookie()->forget(\App\Http\Middleware\AdminSesiAktif::COOKIE_INGAT));
    }
}
