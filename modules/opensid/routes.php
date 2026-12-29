<?php

use Illuminate\Support\Facades\Route;
use Modules\Opensid\Http\OpensidController as C;

Route::prefix('sistem/opensid')->group(function () {
    Route::get('/', [C::class, 'index'])->name('opensid.index');
    Route::post('/', [C::class, 'simpan'])->name('opensid.simpan');
    Route::post('/sinkron', [C::class, 'sinkron'])->name('opensid.sinkron')->middleware('throttle:6,1');
    Route::post('/konflik/{konflik}', [C::class, 'konflik'])->name('opensid.konflik');
});
