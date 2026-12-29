<?php

namespace Modules\Iot\Models;

use App\Modules\ModuleModel;

class DataSensor extends ModuleModel
{
    protected $table = 'data_sensor';
    protected $casts = [
        'waktu' => 'datetime',
        'nilai' => 'float',
    ];

    public function perangkat() { return $this->belongsTo(\Modules\Iot\Models\Perangkat::class, 'perangkat_id')->withTrashed(); }
}
