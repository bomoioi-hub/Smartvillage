<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Tanam extends ModuleModel
{
    protected $table = 'tanam';
    protected $casts = [
        'tanggal_tanam' => 'date:Y-m-d',
        'estimasi_panen' => 'date:Y-m-d',
        'luas_tanam_ha' => 'float',
        'estimasi_produksi_kg' => 'float',
    ];

    public function lahan() { return $this->belongsTo(\Modules\Farming\Models\Lahan::class, 'lahan_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }

    public function daftarPanen() { return $this->hasMany(\Modules\Farming\Models\Panen::class, 'tanam_id'); }

    public function daftarSaprodi() { return $this->hasMany(\Modules\Farming\Models\Saprodi::class, 'tanam_id'); }
}
