<?php

namespace Modules\FoodSecurity\Models;

use App\Modules\ModuleModel;

class KebutuhanPangan extends ModuleModel
{
    protected $table = 'kebutuhan_pangan';
    protected $casts = [
        'tahun' => 'integer',
        'jumlah_penduduk' => 'integer',
        'konsumsi_kg_kapita_tahun' => 'float',
    ];

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
