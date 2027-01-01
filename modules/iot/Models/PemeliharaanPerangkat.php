<?php

namespace Modules\Iot\Models;

use App\Modules\ModuleModel;

class PemeliharaanPerangkat extends ModuleModel
{
    protected $table = 'pemeliharaan_perangkat';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'biaya' => 'float',
        'berikutnya' => 'date:Y-m-d',
    ];

    public function perangkat() { return $this->belongsTo(\Modules\Iot\Models\Perangkat::class, 'perangkat_id')->withTrashed(); }
}
