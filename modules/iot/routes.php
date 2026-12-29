<?php

use Illuminate\Support\Facades\Route;
use Modules\Iot\Http\IotController as C;

Route::prefix('iot')->name('iot.')->group(function () {
    Route::get('pantau', [C::class, 'pantau'])->name('pantau');
    Route::get('data/{id}', [C::class, 'data'])->whereNumber('id')->name('data');
    Route::post('token/{id}', [C::class, 'token'])->whereNumber('id')->name('token');
});
