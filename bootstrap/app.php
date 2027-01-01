<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $m): void {
        $m->prepend(\App\Http\Middleware\PastikanTerpasang::class);
        $m->append(\App\Http\Middleware\HeaderKeamanan::class);
        $m->alias(['aktif' => \App\Http\Middleware\PenggunaAktif::class, 'modul' => \App\Http\Middleware\ModulAktif::class, 'portal' => \App\Http\Middleware\Portal::class, 'catat.api' => \App\Http\Middleware\CatatApi::class, 'desa.api' => \App\Http\Middleware\DesaApi::class]);
        $m->authenticateSessions();
        $m->redirectGuestsTo(fn () => route('login'));
        $m->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $e): void {
        $e->shouldRenderJsonWhen(fn (Request $r) => $r->is('api/*') || $r->expectsJson());
        // Benturan data unik pada API adalah kesalahan isian, bukan kesalahan server.
        $e->map(\Illuminate\Database\UniqueConstraintViolationException::class, fn ($x) => request()->is('api/v1/data/*') ? \Illuminate\Validation\ValidationException::withMessages(['data' => 'Data dengan kombinasi yang sama sudah ada.']) : $x);
        $e->dontFlash(['password', 'password_confirmation', 'otorisasi_sandi', 'db_password']);
    })->create();
