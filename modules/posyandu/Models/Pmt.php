<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class Pmt extends ModuleModel
{
    protected $table = 'pmt';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function balita() { return $this->belongsTo(\Modules\Posyandu\Models\Balita::class, 'balita_id')->withTrashed(); }
}
