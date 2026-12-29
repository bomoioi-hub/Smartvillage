<?php

namespace App\Http\Middleware;

use App\Models\Village;
use App\Support\Tenancy;
use Closure;
use Illuminate\Http\Request;

/** Portal publik berjalan dalam konteks satu desa, tanpa memandang akun yang sedang masuk. */
class Portal
{
    public function handle(Request $r, Closure $next)
    {
        $v = Village::with('region', 'koneksi')->where('slug', $r->route('slug'))->where('active', true)->firstOrFail();
        app()->instance('portal.desa', $v);
        view()->share('d', $v);

        return app(Tenancy::class)->runAs($v->id, fn () => $next($r));
    }
}
