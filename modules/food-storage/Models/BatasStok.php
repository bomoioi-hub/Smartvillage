<?php

namespace Modules\FoodStorage\Models;

use App\Modules\ModuleModel;

class BatasStok extends ModuleModel
{
    protected $table = 'batas_stok';
    protected $casts = [
        'stok_minimum' => 'float',
        'stok_maksimum' => 'float',
        'hari_peringatan' => 'integer',
    ];

    public function gudang() { return $this->belongsTo(\Modules\FoodStorage\Models\Gudang::class, 'gudang_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
