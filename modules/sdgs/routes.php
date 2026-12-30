<?php

use Illuminate\Support\Facades\Route;
use Modules\Sdgs\Http\SdgsController as C;

Route::prefix('sdgs')->name('sdgs.')->group(function () {
    Route::get('/', [C::class, 'index'])->name('index');
    Route::get('penilaian', [C::class, 'penilaian'])->name('penilaian');
    Route::post('penilaian', [C::class, 'buat'])->name('buat');
    Route::get('penilaian/{id}', [C::class, 'rinci'])->whereNumber('id')->name('rinci');
    Route::post('penilaian/{id}', [C::class, 'isi'])->whereNumber('id')->name('isi');
    Route::post('penilaian/{id}/otomatis', [C::class, 'otomatis'])->whereNumber('id')->name('otomatis');
    Route::post('penilaian/{id}/status', [C::class, 'status'])->whereNumber('id')->name('status');
    Route::post('penilaian/{id}/bukti', [C::class, 'bukti'])->whereNumber('id')->name('bukti');
    Route::get('bukti/{id}', [C::class, 'berkas'])->whereNumber('id')->name('berkas');
    Route::get('pemetaan', [C::class, 'pemetaan'])->name('pemetaan');
    Route::post('pemetaan', [C::class, 'simpanPemetaan'])->name('pemetaan.simpan');
    Route::post('salin-indikator', [C::class, 'salin'])->name('salin');
});
