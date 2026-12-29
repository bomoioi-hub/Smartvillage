<?php

use Illuminate\Support\Facades\Route;
use Modules\Pos\Http\KasirController as C;

Route::prefix('pos')->name('pos.')->group(function () {
    Route::get('kasir', [C::class, 'kasir'])->name('kasir');
    Route::post('shift/buka', [C::class, 'buka'])->name('buka');
    Route::post('shift/tutup', [C::class, 'tutup'])->name('tutup');
    Route::get('produk', [C::class, 'produk'])->name('produk');
    Route::post('jual', [C::class, 'jual'])->name('jual');
    Route::get('struk/{id}', [C::class, 'struk'])->whereNumber('id')->name('struk');
    Route::post('kembalikan/{id}', [C::class, 'kembalikan'])->whereNumber('id')->middleware('throttle:10,1')->name('kembalikan');
    Route::get('laporan', [C::class, 'laporan'])->name('laporan');
});
