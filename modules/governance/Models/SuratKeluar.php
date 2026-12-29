<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class SuratKeluar extends ModuleModel
{
    protected $table = 'surat_keluar';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}
