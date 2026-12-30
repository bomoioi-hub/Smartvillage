<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexIndicators extends ModuleModel
{
    protected $table = 'village_index_indicators';
    protected static bool $tenant = false;
    protected $casts = [
        'urutan' => 'integer',
        'opsi' => 'array',
        'skor_maks' => 'float',
    ];

    public function dimension() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexDimensions::class, 'dimension_id')->withTrashed(); }

    public function daftarVillageIndexScores() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexScores::class, 'indicator_id'); }
}
