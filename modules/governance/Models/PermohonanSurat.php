<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class PermohonanSurat extends ModuleModel
{
    protected $table = 'permohonan_surat';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'tanggal_ubah' => 'date:Y-m-d',
    ];
}
