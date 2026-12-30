<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexTypes extends ModuleModel
{
    protected $table = 'village_index_types';
    protected static bool $tenant = false;
    protected $casts = [
    ];

    public function daftarVillageIndexVersions() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexVersions::class, 'type_id'); }
}
