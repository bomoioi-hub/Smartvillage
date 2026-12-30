<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiDataMappings extends ModuleModel
{
    protected $table = 'api_data_mappings';
    protected static bool $tenant = false;
    protected $casts = [
    ];

    public function endpoint() { return $this->belongsTo(\Modules\Integrasi\Models\ApiEndpoints::class, 'endpoint_id')->withTrashed(); }
}
