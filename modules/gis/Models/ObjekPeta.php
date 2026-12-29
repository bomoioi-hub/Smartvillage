<?php

namespace Modules\Gis\Models;

use App\Modules\ModuleModel;

class ObjekPeta extends ModuleModel
{
    protected $table = 'objek_peta';
    protected $casts = [
        'luas_m2' => 'float',
        'panjang_m' => 'float',
        'publik' => 'boolean',
    ];
}
