<?php

namespace Modules\Perencanaan\Models;

use App\Modules\ModuleModel;

class VillageRecommendations extends ModuleModel
{
    protected $table = 'village_recommendations';
    protected $casts = [
        'tahun' => 'integer',
    ];
}
