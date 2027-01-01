<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class KaderDesa extends ModuleModel
{
    protected $table = 'kader_desa';
    protected $casts = [
        'umur' => 'integer',
    ];
}
