<?php

namespace App\Http\Middleware;

use App\Modules\ModuleManager;
use Closure;
use Illuminate\Http\Request;

class ModulAktif
{
    public function __construct(private ModuleManager $mm) {}

    public function handle(Request $r, Closure $next, ?string $kunci = null)
    {
        abort_unless($this->mm->enabled($kunci ?? (string) $r->route('modul')), 404, 'Modul tidak aktif.');

        return $next($r);
    }
}
