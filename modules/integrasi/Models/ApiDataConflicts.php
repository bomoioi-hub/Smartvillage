<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiDataConflicts extends ModuleModel
{
    protected $table = 'api_data_conflicts';
    protected static bool $tenant = false;
    protected $casts = [
        'desa_id' => 'integer',
        'data_lokal' => 'array',
        'data_sumber' => 'array',
    ];

    public function batch() { return $this->belongsTo(\Modules\Integrasi\Models\ApiImportBatches::class, 'batch_id')->withTrashed(); }
}
