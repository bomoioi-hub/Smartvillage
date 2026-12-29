<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function izin(string $nama): void
    {
        abort_unless(auth()->user()?->punyaIzin($nama), 403, 'Anda tidak memiliki izin untuk tindakan ini.');
    }
}
