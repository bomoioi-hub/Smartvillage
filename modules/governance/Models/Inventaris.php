<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class Inventaris extends ModuleModel
{
    protected $table = 'inventaris';
    protected $casts = [
        'tahun' => 'integer',
        'harga' => 'float',
    ];
}
