<?php

namespace Modules\FoodSecurity\Models;

use App\Modules\ModuleModel;

class HargaPangan extends ModuleModel
{
    protected $table = 'harga_pangan';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'harga' => 'float',
    ];

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
