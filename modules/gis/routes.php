<?php

use Illuminate\Support\Facades\Route;
use Modules\Gis\Http\PetaController as C;

Route::get('gis/peta', [C::class, 'peta'])->name('gis.peta');
Route::get('gis/data', [C::class, 'data'])->name('gis.data');
Route::get('gis/ekspor', [C::class, 'ekspor'])->name('gis.ekspor');
Route::post('gis/impor', [C::class, 'impor'])->name('gis.impor');
Route::post('gis/objek', [C::class, 'simpan'])->name('gis.simpan');
Route::get('gis/status', \Modules\Gis\Http\StatusController::class)->name('gis.status');
