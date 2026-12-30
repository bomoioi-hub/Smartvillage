<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexDimensions extends ModuleModel
{
    protected $table = 'village_index_dimensions';
    protected static bool $tenant = false;
    protected $casts = [
        'urutan' => 'integer',
        'skor_maks' => 'float',
        'bobot' => 'float',
    ];

    public function version() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexVersions::class, 'version_id')->withTrashed(); }

    public function daftarVillageIndexIndicators() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexIndicators::class, 'dimension_id'); }

    public function daftarVillageIndexScores() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexScores::class, 'dimension_id'); }
}
