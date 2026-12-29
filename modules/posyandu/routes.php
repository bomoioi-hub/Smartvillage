<?php

use Illuminate\Support\Facades\Route;
use Modules\Posyandu\Http\PantauanController as C;

Route::get('posyandu/pantauan', [C::class, 'index'])->name('posyandu.pantauan');
Route::get('posyandu/anak/{id}', [C::class, 'anak'])->whereNumber('id')->name('posyandu.anak');
Route::post('posyandu/tinjau/{id}', [C::class, 'tinjau'])->whereNumber('id')->name('posyandu.tinjau');
