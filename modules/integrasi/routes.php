<?php

use Illuminate\Support\Facades\Route;
use Modules\Integrasi\Http\IntegrasiController as C;

Route::prefix('integrasi')->name('integrasi.')->group(function () {
    Route::get('/', [C::class, 'index'])->name('index');
    Route::post('penyedia/{id}/uji', [C::class, 'uji'])->whereNumber('id')->middleware('throttle:10,1')->name('uji');
    Route::post('penyedia/{id}/kunci', [C::class, 'kunci'])->whereNumber('id')->name('kunci');
    Route::post('penyedia/{id}/aktif', [C::class, 'aktif'])->whereNumber('id')->name('aktif');
    Route::get('sinkronisasi', [C::class, 'sinkron'])->name('sinkron');
    Route::post('sinkronisasi/{id}', [C::class, 'jalankan'])->whereNumber('id')->middleware('throttle:10,1')->name('jalankan');
    Route::get('impor', [C::class, 'impor'])->name('impor');
    Route::post('impor', [C::class, 'unggah'])->middleware('throttle:10,1')->name('unggah');
    Route::get('impor/{id}', [C::class, 'tinjau'])->whereNumber('id')->name('tinjau');
    Route::post('impor/{id}', [C::class, 'putuskan'])->whereNumber('id')->name('putuskan');
    Route::post('konflik/{id}', [C::class, 'konflik'])->whereNumber('id')->name('konflik');
});
