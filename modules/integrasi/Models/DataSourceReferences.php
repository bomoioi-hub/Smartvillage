<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class DataSourceReferences extends ModuleModel
{
    protected $table = 'data_source_references';
    protected static bool $tenant = false;
    protected $casts = [
        'diperiksa_pada' => 'date:Y-m-d',
    ];
}
