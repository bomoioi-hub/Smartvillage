<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class AturanPangan extends ModuleModel
{
    protected $table = 'aturan_pangan';
    protected static bool $tenant = false;
    protected $casts = [
        'suhu_min' => 'float',
        'suhu_maks' => 'float',
        'batas_menit' => 'integer',
        'batas_menit_tanpa_suhu' => 'integer',
    ];
}
