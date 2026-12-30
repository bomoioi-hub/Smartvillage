<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexScores extends ModuleModel
{
    protected $table = 'village_index_scores';
    protected $casts = [
        'skor' => 'float',
        'nilai' => 'float',
    ];

    public function assessment() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexAssessments::class, 'assessment_id')->withTrashed(); }

    public function dimension() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexDimensions::class, 'dimension_id')->withTrashed(); }

    public function indicator() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexIndicators::class, 'indicator_id')->withTrashed(); }
}
