<?php

use Illuminate\Support\Facades\Route;
use Modules\Administrasi\Http\AdministrasiController as C;

Route::prefix('administrasi')->name('administrasi.')->group(function () {
    Route::get('surat', [C::class, 'surat'])->name('surat');
    Route::get('surat/baru/{jenis}', [C::class, 'baru'])->whereNumber('jenis')->name('surat.baru');
    Route::post('surat/baru/{jenis}', [C::class, 'simpan'])->whereNumber('jenis')->name('surat.simpan');
    Route::post('surat/templat', [C::class, 'templat'])->name('surat.templat');
    Route::post('surat/{id}/verifikasi', [C::class, 'verifikasi'])->whereNumber('id')->name('surat.verifikasi');
    Route::post('surat/{id}/putuskan', [C::class, 'putuskan'])->whereNumber('id')->name('surat.putuskan');
    Route::post('surat/{id}/batalkan', [C::class, 'batalkan'])->whereNumber('id')->name('surat.batalkan');
    Route::get('surat/{id}/{format}', [C::class, 'cetak'])->whereNumber('id')->whereIn('format', ['pratinjau', 'pdf', 'docx'])->name('surat.cetak');
    Route::post('usulan/{id}', [C::class, 'usulan'])->whereNumber('id')->name('usulan');
    Route::get('buku', [C::class, 'buku'])->name('buku');
    Route::get('buku/{buku}/{format?}', [C::class, 'bukuIsi'])->whereIn('format', ['pdf', 'xlsx', 'csv', 'cetak'])->name('buku.isi');
});
