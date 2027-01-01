<?php

use Illuminate\Support\Facades\Route;
use Modules\Ai\Http\AiController as C;

Route::get('ai', [C::class, 'index'])->name('ai.index');
Route::get('ai/model', [C::class, 'model'])->name('ai.model');
Route::post('ai/jalankan/{jenis}', [C::class, 'jalankan'])->middleware('throttle:20,1')->name('ai.jalankan');
Route::get('ai/asisten', [C::class, 'chat'])->name('ai.chat');
Route::post('ai/tanya', [C::class, 'tanya'])->middleware('throttle:30,1')->name('ai.tanya');
