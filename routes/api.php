<?php

use App\Http\Controllers\Api\ApiController as A;
use App\Http\Controllers\PortalController as P;
use App\Http\Controllers\Sistem\ApiKelolaController as K;
use Illuminate\Support\Facades\Route;
use Modules\Iot\Http\IotController;

Route::post('iot/v1/telemetri', [IotController::class, 'telemetri'])->middleware('throttle:iot');

Route::prefix('v1')->group(function () {
    Route::post('masuk', [A::class, 'masuk'])->middleware('throttle:publik');
    Route::get('openapi.json', [K::class, 'openapi'])->middleware('throttle:publik');
    Route::get('kesehatan', [K::class, 'kesehatan'])->middleware('throttle:api');
    Route::get('publik/desa', [P::class, 'apiDesa'])->middleware('throttle:api');
    Route::get('publik/desa/{slug}/statistik', [P::class, 'apiStatistik'])->middleware(['throttle:api', 'portal']);
    Route::middleware(['auth:sanctum', 'aktif', 'catat.api', 'desa.api', 'throttle:api'])->group(function () {
        Route::post('keluar', [A::class, 'keluar']);
        Route::get('saya', [A::class, 'saya']);
        Route::get('modul', [A::class, 'modul']);
        Route::get('dasbor', [A::class, 'dasbor']);
        Route::get('data/{modul}/{res}', [A::class, 'daftar']);
        Route::post('data/{modul}/{res}', [A::class, 'simpan']);
        Route::get('data/{modul}/{res}/{id}', [A::class, 'rinci'])->whereNumber('id');
        Route::patch('data/{modul}/{res}/{id}', [A::class, 'ubah'])->whereNumber('id');
        Route::delete('data/{modul}/{res}/{id}', [A::class, 'hapus'])->whereNumber('id');
    });
});
