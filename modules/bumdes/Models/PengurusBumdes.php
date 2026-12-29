<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class PengurusBumdes extends ModuleModel
{
    protected $table = 'pengurus_bumdes';
    protected $casts = [
        'mulai' => 'date:Y-m-d',
    ];

    public function bumdes() { return $this->belongsTo(\Modules\Bumdes\Models\Bumdes::class, 'bumdes_id')->withTrashed(); }
}
