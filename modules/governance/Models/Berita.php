<?php

namespace Modules\Governance\Models;

use App\Modules\ModuleModel;

class Berita extends ModuleModel
{
    protected $table = 'berita';
    protected $casts = [
        'terbit_pada' => 'date:Y-m-d',
    ];
}
