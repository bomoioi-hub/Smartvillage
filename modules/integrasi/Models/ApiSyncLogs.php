<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiSyncLogs extends ModuleModel
{
    protected $table = 'api_sync_logs';
    protected static bool $tenant = false;
    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
        'permintaan' => 'integer',
        'percobaan' => 'integer',
        'baru' => 'integer',
        'berubah' => 'integer',
        'tetap' => 'integer',
        'konflik' => 'integer',
        'tidak_valid' => 'integer',
    ];

    public function job() { return $this->belongsTo(\Modules\Integrasi\Models\ApiSyncJobs::class, 'job_id')->withTrashed(); }

    public function provider() { return $this->belongsTo(\Modules\Integrasi\Models\ApiProviders::class, 'provider_id')->withTrashed(); }

    public function daftarApiImportBatches() { return $this->hasMany(\Modules\Integrasi\Models\ApiImportBatches::class, 'log_id'); }
}
