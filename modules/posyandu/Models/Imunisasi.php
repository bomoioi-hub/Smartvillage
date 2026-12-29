<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class Imunisasi extends ModuleModel
{
    protected $table = 'imunisasi';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'dosis_ke' => 'integer',
    ];

    public function balita() { return $this->belongsTo(\Modules\Posyandu\Models\Balita::class, 'balita_id')->withTrashed(); }
}
