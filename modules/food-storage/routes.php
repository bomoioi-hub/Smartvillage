<?php

use Illuminate\Support\Facades\Route;
use Modules\FoodStorage\Http\LumbungController as C;

Route::get('lumbung', [C::class, 'index'])->name('lumbung.index');
Route::post('lumbung/{aksi}', [C::class, 'simpan'])->whereIn('aksi', ['terima', 'keluar', 'transfer', 'opname'])->name('lumbung.simpan');
