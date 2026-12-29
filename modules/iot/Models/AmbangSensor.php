<?php

namespace Modules\Iot\Models;

use App\Modules\ModuleModel;

class AmbangSensor extends ModuleModel
{
    protected $table = 'ambang_sensor';
    protected $casts = [
        'minimum' => 'float',
        'maksimum' => 'float',
    ];

    public function perangkat() { return $this->belongsTo(\Modules\Iot\Models\Perangkat::class, 'perangkat_id')->withTrashed(); }
}
