<?php

use Illuminate\Support\Facades\Route;
use Modules\Literasi\Http\LiterasiController as C;

Route::get('pendidikan/ringkasan', [C::class, 'ringkasan'])->name('literasi.ringkasan');
Route::post('perpustakaan/pinjaman/{id}', [C::class, 'kembali'])->whereNumber('id')->name('pinjaman.kembali');
