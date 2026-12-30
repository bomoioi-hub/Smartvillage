<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class DataEksternal extends ModuleModel
{
    protected $table = 'data_eksternal';
    protected static bool $tenant = false;
    protected $casts = [
        'nilai' => 'float',
        'isi' => 'array',
        'diambil_pada' => 'datetime',
    ];
}
