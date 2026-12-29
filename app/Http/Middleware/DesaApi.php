<?php

namespace App\Http\Middleware;

use App\Support\Tenancy;
use Closure;
use Illuminate\Http\Request;

/** Header X-Village-Id memilih desa; ditolak bila di luar kewenangan pemilik token. */
class DesaApi
{
    public function handle(Request $r, Closure $next)
    {
        $t = app(Tenancy::class);
        if ($id = $r->header('X-Village-Id')) {
            abort_unless(in_array((int) $id, $t->accessible(), true), 403, 'Desa di luar kewenangan Anda.');
            $t->pilih((int) $id);
        }

        return $next($r);
    }
}
