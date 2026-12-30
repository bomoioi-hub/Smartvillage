<?php

use Illuminate\Support\Facades\Route;
use Modules\Kualitas\Http\DuplikatController as D;
use Modules\Kualitas\Http\KasusController as K;
use Modules\Kualitas\Http\MutuController as M;

Route::prefix('kualitas')->name('kualitas.')->group(function () {
    Route::get('/', [M::class, 'index'])->name('index');
    Route::post('hitung', [M::class, 'hitung'])->middleware('throttle:6,1')->name('hitung');
    Route::post('bobot', [M::class, 'bobot'])->name('bobot');
    Route::get('duplikat', [D::class, 'index'])->name('duplikat');
    Route::get('duplikat/{id}', [D::class, 'banding'])->whereNumber('id')->name('banding');
    Route::post('duplikat/{id}', [D::class, 'putuskan'])->whereNumber('id')->name('duplikat.putuskan');
    Route::get('kasus', [K::class, 'index'])->name('kasus');
    Route::post('kasus', [K::class, 'buat'])->name('kasus.buat');
    Route::post('kasus/otomatis', [K::class, 'otomatis'])->name('kasus.otomatis');
    Route::post('kasus/{id}/langkah', [K::class, 'langkah'])->whereNumber('id')->name('kasus.langkah');
    Route::post('kasus/{id}/bukti', [K::class, 'bukti'])->whereNumber('id')->name('kasus.bukti');
    Route::get('bukti/{id}', [K::class, 'berkas'])->whereNumber('id')->name('bukti');
    Route::get('koreksi-opensid', [K::class, 'koreksi'])->name('koreksi');
});
