<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class PemeriksaanBalita extends ModuleModel
{
    protected $table = 'pemeriksaan_balita';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'berat_kg' => 'float',
        'tinggi_cm' => 'float',
        'lingkar_kepala_cm' => 'float',
        'lila_cm' => 'float',
        'usia_bulan' => 'integer',
        'z_bbu' => 'float',
        'z_tbu' => 'float',
        'z_bbtb' => 'float',
        'perlu_tinjauan' => 'boolean',
        'ditinjau_oleh' => 'integer',
    ];

    public function balita() { return $this->belongsTo(\Modules\Posyandu\Models\Balita::class, 'balita_id')->withTrashed(); }
}
