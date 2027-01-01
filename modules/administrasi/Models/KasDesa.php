<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class KasDesa extends ModuleModel
{
    protected $table = 'kas_desa';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'penerimaan' => 'float',
        'pengeluaran' => 'float',
    ];
}
