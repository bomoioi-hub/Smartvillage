<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class Anggaran extends ModuleModel
{
    protected $table = 'anggaran';
    protected $casts = [
        'tahun' => 'integer',
        'anggaran' => 'float',
        'realisasi' => 'float',
    ];
}
