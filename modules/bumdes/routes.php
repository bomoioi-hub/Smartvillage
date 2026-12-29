<?php

use Illuminate\Support\Facades\Route;
use Modules\Bumdes\Http\BumdesController as C;

Route::prefix('bumdes')->name('bumdes.')->group(function () {
    Route::get('pembelian', [C::class, 'pembelian'])->name('pembelian');
    Route::post('pembelian', [C::class, 'beli'])->name('beli');
    Route::post('opname', [C::class, 'opname'])->name('opname');
    Route::get('kas', [C::class, 'kas'])->name('kas');
    Route::post('kas', [C::class, 'simpanKas'])->name('kas.simpan');
    Route::post('bayar', [C::class, 'bayar'])->name('bayar');
    Route::post('susut', [C::class, 'susut'])->name('susut');
    Route::get('keuangan', [C::class, 'keuangan'])->name('keuangan');
    Route::post('pesanan/{id}', [C::class, 'pesanan'])->whereNumber('id')->name('pesanan.status');
});
