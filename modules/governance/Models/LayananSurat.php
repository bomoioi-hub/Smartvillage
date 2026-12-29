<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class LayananSurat extends ModuleModel
{
    protected $table = 'layanan_surat';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}
