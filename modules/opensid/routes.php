<?php

use Illuminate\Support\Facades\Route;
use Modules\Opensid\Http\OpensidController as C;

Route::prefix('sistem/opensid')->group(function () {
    Route::get('/', [C::class, 'index'])->name('opensid.index');
    Route::post('/', [C::class, 'simpan'])->name('opensid.simpan');
    Route::post('/sinkron', [C::class, 'sinkron'])->name('opensid.sinkron')->middleware('throttle:6,1');
    Route::post('/pratinjau', [C::class, 'pratinjau'])->name('opensid.pratinjau')->middleware('throttle:6,1');
    Route::post('/batalkan/{id}', [C::class, 'batalkan'])->whereNumber('id')->name('opensid.batalkan');
    Route::post('/konflik/{konflik}', [C::class, 'konflik'])->name('opensid.konflik');
});
