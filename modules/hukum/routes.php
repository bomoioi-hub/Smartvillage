<?php

use Illuminate\Support\Facades\Route;
use Modules\Hukum\Http\HukumController as C;

Route::prefix('hukum')->name('hukum.')->group(function () {
    Route::get('tanya', [C::class, 'tanya'])->name('tanya');
    Route::get('regulasi/{id}/teks', [C::class, 'teks'])->whereNumber('id')->name('teks');
    Route::post('regulasi/{id}/teks', [C::class, 'muat'])->whereNumber('id')->name('muat');
    Route::post('regulasi/daftar-awal', [C::class, 'daftarAwal'])->name('daftar-awal');
    Route::post('naskah/{id}/periksa', [C::class, 'periksa'])->whereNumber('id')->name('periksa');
    Route::get('naskah/{id}/{format?}', [C::class, 'naskah'])->whereNumber('id')->whereIn('format', ['pdf', 'xlsx', 'csv', 'cetak'])->name('naskah');
    Route::post('temuan/{id}', [C::class, 'temuan'])->whereNumber('id')->name('temuan');
    Route::post('naskah/{id}/selesai', [C::class, 'selesai'])->whereNumber('id')->name('selesai');
});
