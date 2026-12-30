<?php

namespace Modules\Peringkat\Models;

use App\Modules\ModuleModel;

class VillageRankingSnapshots extends ModuleModel
{
    protected $table = 'village_ranking_snapshots';
    protected static bool $tenant = false;
    protected $casts = [
        'tahun' => 'integer',
        'populasi' => 'integer',
        'terdaftar' => 'integer',
        'rata_rata' => 'float',
        'diterbitkan' => 'boolean',
        'dihitung_pada' => 'datetime',
    ];

    public function daftarVillageRankings() { return $this->hasMany(\Modules\Peringkat\Models\VillageRankings::class, 'snapshot_id'); }
}
