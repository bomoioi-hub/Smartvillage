<?php

use Illuminate\Support\Facades\Route;
use Modules\Peringatan\Http\KomandoController as C;

Route::get('pusat-komando', [C::class, 'index'])->name('komando');
Route::get('pusat-komando/data', [C::class, 'data'])->name('komando.data');
Route::get('pusat-komando/ekspor/{format}', [C::class, 'ekspor'])->whereIn('format', ['pdf', 'xlsx', 'csv', 'cetak'])->name('komando.ekspor');
Route::post('peringatan/insiden/{id}', [C::class, 'status'])->whereNumber('id')->name('insiden.status');
