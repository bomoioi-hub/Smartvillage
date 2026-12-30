<?php

use Illuminate\Support\Facades\Route;
use Modules\Peringkat\Http\PeringkatController as C;

Route::prefix('peringkat')->name('peringkat.')->group(function () {
    Route::get('/', [C::class, 'index'])->name('index');
    Route::post('/', [C::class, 'simpan'])->name('simpan');
    Route::get('hasil/{id}', [C::class, 'hasil'])->whereNumber('id')->name('hasil');
    Route::post('hasil/{id}/terbit', [C::class, 'terbit'])->whereNumber('id')->name('terbit');
});
