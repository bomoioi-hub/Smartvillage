<?php

namespace Modules\Peringkat\Models;

use App\Modules\ModuleModel;

class VillageRankingScopes extends ModuleModel
{
    protected $table = 'village_ranking_scopes';
    protected static bool $tenant = false;
    protected $casts = [
    ];
}
