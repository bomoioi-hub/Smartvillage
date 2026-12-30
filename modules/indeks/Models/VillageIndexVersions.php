<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexVersions extends ModuleModel
{
    protected $table = 'village_index_versions';
    protected static bool $tenant = false;
    protected $casts = [
        'tahun_mulai' => 'integer',
        'tahun_akhir' => 'integer',
        'skala_maks' => 'float',
        'ambang' => 'array',
        'terkunci' => 'boolean',
    ];

    public function type() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexTypes::class, 'type_id')->withTrashed(); }

    public function daftarVillageIndexDimensions() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexDimensions::class, 'version_id'); }

    public function daftarVillageIndexAssessments() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexAssessments::class, 'version_id'); }
}
