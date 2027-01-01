<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class BeasiswaDesa extends ModuleModel
{
    protected $table = 'beasiswa_desa';
    protected $casts = [
        'tahun' => 'integer',
        'penerima' => 'encrypted',
        'nilai' => 'float',
    ];
}
