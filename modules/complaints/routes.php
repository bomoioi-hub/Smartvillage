<?php

use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Complaints\Services\PengaduanService;

Route::post('pengaduan/{id}/status', function (Request $r, int $id, ResourceQuery $rq, ModuleManager $mm, PengaduanService $s, Tenancy $t) {
    abort_unless($r->user()->punyaIzin('complaints.pengaduan.verifikasi'), 403);
    $p = $rq->for($mm->resource('complaints.pengaduan'))->findOrFail($id);
    $d = $r->validate(['status' => 'required|string', 'catatan' => 'required|string|min:5|max:2000', 'penanggung_jawab_id' => 'nullable|integer']);
    $t->runAs($p->village_id, fn () => $s->ubah($p, $d['status'], $d['catatan'], $r->boolean('publik'), $d['penanggung_jawab_id'] ?? null));

    return back()->with('sukses', 'Status pengaduan diperbarui.');
})->whereNumber('id')->name('pengaduan.status');

Route::post('pengaduan/{id}/nilai', function (Request $r, int $id) {
    $p = \Modules\Complaints\Models\Pengaduan::where('created_by', $r->user()->id)->where('status', 'selesai')->whereNull('nilai')->findOrFail($id);
    $p->update($r->validate(['nilai' => 'required|integer|between:1,5', 'ulasan' => 'nullable|string|max:190']));

    return back()->with('sukses', 'Terima kasih atas penilaian Anda.');
})->whereNumber('id')->name('pengaduan.nilai');
