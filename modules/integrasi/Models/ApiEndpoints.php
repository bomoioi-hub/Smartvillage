<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiEndpoints extends ModuleModel
{
    protected $table = 'api_endpoints';
    protected static bool $tenant = false;
    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function provider() { return $this->belongsTo(\Modules\Integrasi\Models\ApiProviders::class, 'provider_id')->withTrashed(); }

    public function daftarApiDataMappings() { return $this->hasMany(\Modules\Integrasi\Models\ApiDataMappings::class, 'endpoint_id'); }

    public function daftarApiSyncJobs() { return $this->hasMany(\Modules\Integrasi\Models\ApiSyncJobs::class, 'endpoint_id'); }
}
