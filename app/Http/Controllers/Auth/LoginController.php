<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
