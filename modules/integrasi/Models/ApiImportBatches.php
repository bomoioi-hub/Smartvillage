<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiImportBatches extends ModuleModel
{
    protected $table = 'api_import_batches';
    protected static bool $tenant = false;
    protected $hidden = ['checksum'];
    protected $casts = [
        'tahun' => 'integer',
        'jumlah' => 'integer',
        'ringkasan' => 'array',
        'diputuskan_pada' => 'datetime',
    ];

    public function log() { return $this->belongsTo(\Modules\Integrasi\Models\ApiSyncLogs::class, 'log_id')->withTrashed(); }

    public function daftarApiImportRows() { return $this->hasMany(\Modules\Integrasi\Models\ApiImportRows::class, 'batch_id'); }

    public function daftarApiDataConflicts() { return $this->hasMany(\Modules\Integrasi\Models\ApiDataConflicts::class, 'batch_id'); }
}
