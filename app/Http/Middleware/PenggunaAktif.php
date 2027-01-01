<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PenggunaAktif
{
    public function handle(Request $r, Closure $next)
    {
        $u = $r->user();
        if (! $u->active) {
            if ($r->is('api/*')) {
                abort(403, 'Akun dinonaktifkan.');
            }
            auth()->guard('web')->logout();
            $r->session()->invalidate();

            return redirect()->route('login')->withErrors(['username' => 'Akun Anda dinonaktifkan.']);
        }
        if ($u->must_change_password && ! $r->routeIs('profil*', 'logout')) {
            return $r->is('api/*') ? abort(403, 'Ganti kata sandi lebih dahulu.') : redirect()->route('profil')->with('peringatan', 'Ganti kata sandi awal Anda sebelum melanjutkan.');
        }
        // Akses API tetap tertutup sampai kewajiban verifikasi dua langkah dipenuhi lewat web.
        if (! $u->mfa_aktif_pada && ! $r->routeIs('profil*', 'keamanan*', 'logout') && app(\App\Services\MfaService::class)->wajib($u)) {
            return $r->is('api/*') ? abort(403, 'Aktifkan verifikasi dua langkah lebih dahulu.') : redirect()->route('keamanan')->with('peringatan', 'Peran Anda wajib memakai verifikasi dua langkah. Aktifkan sebelum melanjutkan.');
        }

        return $next($r);
    }
}
