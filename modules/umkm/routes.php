<?php

use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('umkm/verifikasi/{id}', function (Request $r, int $id, ResourceQuery $rq, ModuleManager $mm, Tenancy $t) {
    abort_unless($r->user()->punyaIzin('umkm.umkm.verifikasi'), 403);
    $m = $rq->for($mm->resource('umkm.umkm'))->findOrFail($id);
    $m->update($r->validate(['status' => 'required|in:terverifikasi,nonaktif,diajukan']));

    return back()->with('sukses', 'Status UMKM diperbarui.');
})->whereNumber('id')->name('umkm.verifikasi');
