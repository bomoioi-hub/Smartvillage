<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class Agenda extends ModuleModel
{
    protected $table = 'agenda';
    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
        'publik' => 'boolean',
    ];
}
