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

        return $next($r);
    }
}
