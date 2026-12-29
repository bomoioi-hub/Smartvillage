<?php

use Modules\Farming\Models\Panen;
use Modules\Farming\Models\Tanam;

Panen::saving(function (Panen $p) { $p->pendapatan = round($p->jumlah_kg * $p->harga_kg, 2); });
Tanam::saving(function (Tanam $t) {
    if ($t->estimasi_panen < $t->tanggal_tanam) {
        throw Illuminate\Validation\ValidationException::withMessages(['estimasi_panen' => 'Estimasi panen mendahului tanggal tanam.']);
    }
    if ($t->luas_tanam_ha > $t->lahan->luas_ha) {
        throw Illuminate\Validation\ValidationException::withMessages(['luas_tanam_ha' => 'Luas tanam melebihi luas lahan.']);
    }
});
