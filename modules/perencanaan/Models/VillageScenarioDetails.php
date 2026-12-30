<?php

namespace Modules\Perencanaan\Models;

use App\Modules\ModuleModel;

class VillageScenarioDetails extends ModuleModel
{
    protected $table = 'village_scenario_details';
    protected $casts = [
        'indikator_id' => 'integer',
        'nilai_awal' => 'float',
        'nilai_target' => 'float',
        'dampak' => 'float',
        'anggaran' => 'float',
    ];

    public function scenario() { return $this->belongsTo(\Modules\Perencanaan\Models\VillageScenarios::class, 'scenario_id')->withTrashed(); }
}
