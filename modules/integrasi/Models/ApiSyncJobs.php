<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiSyncJobs extends ModuleModel
{
    protected $table = 'api_sync_jobs';
    protected static bool $tenant = false;
    protected $casts = [
        'perlu_persetujuan' => 'boolean',
        'aktif' => 'boolean',
        'berikutnya' => 'datetime',
        'terakhir' => 'datetime',
    ];

    public function endpoint() { return $this->belongsTo(\Modules\Integrasi\Models\ApiEndpoints::class, 'endpoint_id')->withTrashed(); }

    public function daftarApiSyncLogs() { return $this->hasMany(\Modules\Integrasi\Models\ApiSyncLogs::class, 'job_id'); }
}
