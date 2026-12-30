<?php

namespace Modules\Kualitas\Models;

use App\Modules\ModuleModel;

class DugaanDuplikat extends ModuleModel
{
    protected $table = 'dugaan_duplikat';
    protected $casts = [
        'skor' => 'float',
        'rincian' => 'array',
        'diperiksa_pada' => 'datetime',
    ];

    public function pendudukA() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_a_id')->withTrashed(); }

    public function pendudukB() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_b_id')->withTrashed(); }

    public function daftarKasusData() { return $this->hasMany(\Modules\Kualitas\Models\KasusData::class, 'duplikat_id'); }
}
