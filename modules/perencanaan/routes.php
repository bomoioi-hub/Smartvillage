<?php

use Illuminate\Support\Facades\Route;
use Modules\Perencanaan\Http\PerencanaanController as C;

Route::prefix('perencanaan')->name('perencanaan.')->group(function () {
    Route::get('rekomendasi', [C::class, 'rekomendasi'])->name('rekomendasi');
    Route::post('rekomendasi', [C::class, 'susun'])->middleware('throttle:20,1')->name('susun');
    Route::post('rekomendasi/{id}', [C::class, 'tanggapi'])->whereNumber('id')->name('tanggapi');
    Route::get('simulasi', [C::class, 'simulasi'])->name('simulasi');
    Route::post('simulasi', [C::class, 'buat'])->name('buat');
    Route::get('simulasi/{id}', [C::class, 'rinci'])->whereNumber('id')->name('rinci');
    Route::post('simulasi/{id}', [C::class, 'ubah'])->whereNumber('id')->name('ubah');
    Route::delete('simulasi/{id}', [C::class, 'hapus'])->whereNumber('id')->name('hapus');
});
