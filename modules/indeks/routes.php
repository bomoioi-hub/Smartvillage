<?php

use Illuminate\Support\Facades\Route;
use Modules\Indeks\Http\IndeksController as C;

Route::prefix('indeks')->name('indeks.')->group(function () {
    Route::get('idm', fn (C $c) => $c->daftar('IDM'))->name('idm');
    Route::get('desa', fn (C $c) => $c->daftar('INDEKS_DESA'))->name('desa');
    Route::post('penilaian', [C::class, 'buat'])->name('buat');
    Route::get('penilaian/{id}', [C::class, 'rinci'])->whereNumber('id')->name('rinci');
    Route::post('penilaian/{id}', [C::class, 'isi'])->whereNumber('id')->name('isi');
    Route::post('penilaian/{id}/status', [C::class, 'status'])->whereNumber('id')->name('status');
});
