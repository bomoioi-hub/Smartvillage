<?php

namespace Modules\Health\Models;

use App\Modules\ModuleModel;

class Intervensi extends ModuleModel
{
    protected $table = 'intervensi';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function balita() { return $this->belongsTo(\Modules\Posyandu\Models\Balita::class, 'balita_id')->withTrashed(); }
}
