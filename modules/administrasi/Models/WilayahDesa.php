<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class WilayahDesa extends ModuleModel
{
    protected $table = 'wilayah_desa';
    protected $casts = [
        'aktif' => 'boolean',
    ];
}
