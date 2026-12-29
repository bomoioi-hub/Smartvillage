<?php

namespace App\Http\Middleware;

use App\Support\Installer;
use Closure;
use Illuminate\Http\Request;

class PastikanTerpasang
{
    public function handle(Request $r, Closure $next)
    {
        $install = $r->is('install', 'install/*');
        if (! Installer::installed()) {
            // Sesi dan cache memakai berkas karena basis data belum tentu tersedia.
            config(['session.driver' => 'file', 'cache.default' => 'file']);

            return $install ? $next($r) : redirect($r->getBaseUrl().'/install');
        }

        return $install ? abort(404) : $next($r);
    }
}
