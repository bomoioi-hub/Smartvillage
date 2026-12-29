<?php

namespace Modules\Iot\Models;

use App\Modules\ModuleModel;

class SensorHarian extends ModuleModel
{
    protected $table = 'sensor_harian';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'rata' => 'float',
        'minimum' => 'float',
        'maksimum' => 'float',
        'jumlah_data' => 'integer',
    ];

    public function perangkat() { return $this->belongsTo(\Modules\Iot\Models\Perangkat::class, 'perangkat_id')->withTrashed(); }
}
