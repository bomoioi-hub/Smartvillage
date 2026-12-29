<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class Aparatur extends ModuleModel
{
    protected $table = 'aparatur';
    protected $casts = [
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];
}
