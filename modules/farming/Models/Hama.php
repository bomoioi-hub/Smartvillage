<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Hama extends ModuleModel
{
    protected $table = 'hama';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function lahan() { return $this->belongsTo(\Modules\Farming\Models\Lahan::class, 'lahan_id')->withTrashed(); }
}
