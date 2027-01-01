<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class Notulen extends ModuleModel
{
    protected $table = 'notulen';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'peserta' => 'integer',
        'perempuan' => 'integer',
    ];
}
