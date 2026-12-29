<?php

namespace Modules\FoodSecurity\Models;

use App\Modules\ModuleModel;

class DistribusiPangan extends ModuleModel
{
    protected $table = 'distribusi_pangan';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah_kg' => 'float',
    ];

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
