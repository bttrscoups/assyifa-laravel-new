<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Sesi admin wajib login ulang bila browser sudah ditutup.
// Selama halaman admin terbuka, admin.js mengirim "ping" tiap menit sehingga sesi tetap aktif.
// Bila tidak ada aktivitas lebih dari batas waktu (browser ditutup, tab ditutup, atau komputer tidur),
// sesi dianggap berakhir dan admin diarahkan ke halaman login.
class AdminSesiAktif
{
    public const KUNCI = 'admin_terakhir_aktif';

    public const COOKIE_INGAT = 'admin_ingat_sampai';

    public function handle(Request $request, Closure $next): Response
    {
        $batasDetik = (int) config('session.admin_idle_menit', 5) * 60;
        $terakhir = (int) $request->session()->get(self::KUNCI, 0);

        $sesiTerputus = $terakhir === 0 || now()->timestamp - $terakhir > $batasDetik;

        // "Ingat saya" masih berlaku: browser boleh ditutup, admin tetap login sampai batas harinya.
        $ingatSampai = (int) $request->cookie(self::COOKIE_INGAT, 0);
        if ($sesiTerputus && $ingatSampai > now()->timestamp) {
            $sesiTerputus = false;
        }

        if ($sesiTerputus) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->routeIs('admin.ping')) {
                return response()->json(['message' => 'Sesi berakhir.'], 401);
            }

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi admin sudah berakhir. Silakan login kembali.'])
                ->withCookie(cookie()->forget(self::COOKIE_INGAT));
        }

        $request->session()->put(self::KUNCI, now()->timestamp);

        return $next($request);
    }
}
