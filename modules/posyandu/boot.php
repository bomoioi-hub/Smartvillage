<?php

use Modules\Posyandu\Models\Balita;
use Modules\Posyandu\Models\PemeriksaanBalita;
use Modules\Posyandu\Services\AntropometriService;

PemeriksaanBalita::saving(function (PemeriksaanBalita $p) {
    $b = Balita::findOrFail($p->balita_id);
    if ($p->tanggal < $b->tanggal_lahir) {
        throw Illuminate\Validation\ValidationException::withMessages(['tanggal' => 'Tanggal pemeriksaan mendahului tanggal lahir.']);
    }
    if ($p->isDirty(['berat_kg', 'tinggi_cm', 'cara_ukur', 'tanggal', 'balita_id'])) {
        $h = app(AntropometriService::class)->hitung($b->jenis_kelamin, $b->tanggal_lahir, $p->tanggal, $p->berat_kg, $p->tinggi_cm, $p->cara_ukur, $p->lingkar_kepala_cm);
        unset($h['z_lku']);
        $p->forceFill($h);
    }
});
