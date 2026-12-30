<?php

namespace Modules\Perencanaan\Models;

use App\Modules\ModuleModel;

class VillageScenarios extends ModuleModel
{
    protected $table = 'village_scenarios';
    protected $casts = [
        'acuan_id' => 'integer',
        'tahun_dasar' => 'integer',
        'jangka_tahun' => 'integer',
        'nilai_awal' => 'float',
        'nilai_akhir' => 'float',
        'anggaran' => 'float',
    ];

    public function daftarVillageScenarioDetails() { return $this->hasMany(\Modules\Perencanaan\Models\VillageScenarioDetails::class, 'scenario_id'); }
}
