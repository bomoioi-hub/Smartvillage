<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class StatistikPenduduk extends ModuleModel
{
    protected $table = 'statistik_penduduk';
    protected $casts = [
        'laki' => 'integer',
        'perempuan' => 'integer',
        'jumlah' => 'integer',
        'per_tanggal' => 'date:Y-m-d',
    ];
}
