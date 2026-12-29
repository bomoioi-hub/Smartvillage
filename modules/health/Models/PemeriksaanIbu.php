<?php

namespace Modules\Health\Models;

use App\Modules\ModuleModel;

class PemeriksaanIbu extends ModuleModel
{
    protected $table = 'pemeriksaan_ibu';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'berat_kg' => 'float',
        'lila_cm' => 'float',
        'tinggi_fundus_cm' => 'float',
        'tablet_fe' => 'integer',
    ];

    public function ibu() { return $this->belongsTo(\Modules\Health\Models\Ibu::class, 'ibu_id')->withTrashed(); }
}
