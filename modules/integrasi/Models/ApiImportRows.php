<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiImportRows extends ModuleModel
{
    protected $table = 'api_import_rows';
    protected static bool $tenant = false;
    protected $casts = [
        'nomor' => 'integer',
        'desa_id' => 'integer',
        'data' => 'array',
    ];

    public function batch() { return $this->belongsTo(\Modules\Integrasi\Models\ApiImportBatches::class, 'batch_id')->withTrashed(); }
}
