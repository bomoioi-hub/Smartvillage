<?php

namespace Modules\FoodSecurity\Models;

use App\Modules\ModuleModel;

class KonsumsiPangan extends ModuleModel
{
    protected $table = 'konsumsi_pangan';
    protected $casts = [
        'periode' => 'date:Y-m-d',
        'jumlah_kg' => 'float',
        'jumlah_responden' => 'integer',
    ];

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
