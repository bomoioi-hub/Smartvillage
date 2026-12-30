<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiProviders extends ModuleModel
{
    protected $table = 'api_providers';
    protected static bool $tenant = false;
    protected $casts = [
        'timeout_detik' => 'integer',
        'batas_per_menit' => 'integer',
        'percobaan' => 'integer',
        'cache_menit' => 'integer',
        'aktif' => 'boolean',
        'terakhir_diuji' => 'datetime',
    ];

    public function daftarApiEndpoints() { return $this->hasMany(\Modules\Integrasi\Models\ApiEndpoints::class, 'provider_id'); }

    public function daftarApiCredentials() { return $this->hasMany(\Modules\Integrasi\Models\ApiCredentials::class, 'provider_id'); }

    public function daftarApiSyncLogs() { return $this->hasMany(\Modules\Integrasi\Models\ApiSyncLogs::class, 'provider_id'); }
}
