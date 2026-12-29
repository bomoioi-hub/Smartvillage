<?php

use Illuminate\Support\Facades\Route;
use Modules\Mbg\Http\MbgController as C;

Route::prefix('mbg')->name('mbg.')->group(function () {
    Route::get('papan', [C::class, 'papan'])->name('papan');
    Route::post('surat', [C::class, 'surat'])->name('surat');
    Route::post('surat/{id}/berangkat', [C::class, 'berangkat'])->whereNumber('id')->name('berangkat');
    Route::post('surat/{id}/terima', [C::class, 'terima'])->whereNumber('id')->name('terima');
    Route::get('surat/{id}/cetak', [C::class, 'cetak'])->whereNumber('id')->name('cetak');
    Route::get('kebutuhan', [C::class, 'kebutuhan'])->name('kebutuhan');
});
