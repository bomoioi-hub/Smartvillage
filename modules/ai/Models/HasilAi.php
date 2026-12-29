<?php

namespace Modules\Ai\Models;

use App\Modules\ModuleModel;

class HasilAi extends ModuleModel
{
    protected $table = 'hasil_ai';
    protected $casts = [
        'jumlah_data' => 'integer',
        'mae' => 'float',
        'mape' => 'float',
        'hasil' => 'array',
    ];
}
