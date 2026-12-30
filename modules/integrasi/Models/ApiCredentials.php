<?php

namespace Modules\Integrasi\Models;

use App\Modules\ModuleModel;

class ApiCredentials extends ModuleModel
{
    protected $table = 'api_credentials';
    protected static bool $tenant = false;
    protected $casts = [
        'kunci' => 'encrypted',
    ];

    public function provider() { return $this->belongsTo(\Modules\Integrasi\Models\ApiProviders::class, 'provider_id')->withTrashed(); }
}
