<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexAssessments extends ModuleModel
{
    protected $table = 'village_index_assessments';
    protected $casts = [
        'tahun' => 'integer',
        'nilai' => 'float',
        'cakupan' => 'float',
        'salinan_metode' => 'array',
        'dihitung_pada' => 'datetime',
    ];

    public function version() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexVersions::class, 'version_id')->withTrashed(); }

    public function daftarVillageIndexScores() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexScores::class, 'assessment_id'); }

    public function daftarVillageIndexHistory() { return $this->hasMany(\Modules\Indeks\Models\VillageIndexHistory::class, 'assessment_id'); }
}
