<?php

use Illuminate\Support\Facades\Route;
use Modules\Wilayah\Http\RegistrasiController as G;
use Modules\Wilayah\Http\WilayahNasionalController as W;

Route::prefix('wilayah')->name('wilayah.')->group(function () {
    Route::get('/', [W::class, 'index'])->name('index');
    Route::get('anak', [W::class, 'anak'])->name('anak');
    Route::get('ekspor', [W::class, 'ekspor'])->middleware('throttle:10,1')->name('ekspor');
    Route::get('impor', [W::class, 'impor'])->name('impor');
    Route::post('impor', [W::class, 'unggah'])->middleware('throttle:10,1')->name('unggah');
    Route::get('impor/{batch}', [W::class, 'tinjau'])->name('tinjau');
    Route::post('impor/{batch}', [W::class, 'putuskan'])->name('putuskan');
    Route::get('perubahan', [W::class, 'perubahan'])->name('perubahan');
    Route::post('perubahan', [W::class, 'catat'])->name('catat');
    Route::get('{region}', [W::class, 'rinci'])->whereNumber('region')->name('rinci');
});
Route::prefix('registrasi')->name('registrasi.')->group(function () {
    Route::get('/', [G::class, 'index'])->name('index');
    Route::get('baru', [G::class, 'form'])->name('baru');
    Route::post('/', [G::class, 'simpan'])->name('simpan');
    Route::get('{reg}', [G::class, 'rinci'])->whereNumber('reg')->name('rinci');
    Route::get('{reg}/ubah', [G::class, 'form'])->whereNumber('reg')->name('ubah');
    Route::post('{reg}', [G::class, 'simpan'])->whereNumber('reg')->name('perbarui');
    Route::post('{reg}/status', [G::class, 'status'])->whereNumber('reg')->name('status');
    Route::get('{reg}/dokumen', [G::class, 'dokumen'])->whereNumber('reg')->name('dokumen');
});
