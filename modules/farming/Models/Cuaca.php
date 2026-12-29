<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Cuaca extends ModuleModel
{
    protected $table = 'cuaca';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'curah_hujan_mm' => 'float',
        'suhu_min' => 'float',
        'suhu_maks' => 'float',
        'kelembapan' => 'float',
    ];
}
