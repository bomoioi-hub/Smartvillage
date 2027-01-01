<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class TanahDesa extends ModuleModel
{
    protected $table = 'tanah_desa';
    protected $casts = [
        'luas_m2' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];
}
