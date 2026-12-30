<?php

namespace Modules\Peringkat\Models;

use App\Modules\ModuleModel;

class VillageRankings extends ModuleModel
{
    protected $table = 'village_rankings';
    protected $casts = [
        'peringkat' => 'integer',
        'skor' => 'float',
        'skor_sebelumnya' => 'float',
        'perubahan_skor' => 'float',
        'perubahan_persen' => 'float',
        'perubahan_peringkat' => 'integer',
    ];

    public function snapshot() { return $this->belongsTo(\Modules\Peringkat\Models\VillageRankingSnapshots::class, 'snapshot_id')->withTrashed(); }
}
