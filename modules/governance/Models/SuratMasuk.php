<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class SuratMasuk extends ModuleModel
{
    protected $table = 'surat_masuk';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}
