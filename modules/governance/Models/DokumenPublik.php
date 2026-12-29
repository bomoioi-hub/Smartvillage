<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class DokumenPublik extends ModuleModel
{
    protected $table = 'dokumen_publik';
    protected $casts = [
        'tahun' => 'integer',
    ];
}
