<?php

use Illuminate\Support\Facades\Route;
use Modules\Kependudukan\Http\PendudukController as C;

Route::prefix('kependudukan')->name('kependudukan.')->group(function () {
    Route::get('impor', [C::class, 'impor'])->name('impor');
    Route::get('impor/contoh', [C::class, 'contoh'])->name('contoh');
    Route::post('impor', [C::class, 'unggah'])->middleware('throttle:10,1')->name('unggah');
    Route::post('penduduk/{id}/verifikasi', [C::class, 'verifikasi'])->whereNumber('id')->name('verifikasi');
    Route::post('dokumen/{id}/musnah', [C::class, 'musnah'])->whereNumber('id')->name('musnah');
});
