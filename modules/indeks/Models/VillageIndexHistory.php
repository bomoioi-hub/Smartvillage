<?php

namespace Modules\Indeks\Models;

use App\Modules\ModuleModel;

class VillageIndexHistory extends ModuleModel
{
    protected $table = 'village_index_history';
    protected $casts = [
        'waktu' => 'datetime',
        'nilai' => 'float',
    ];

    public function assessment() { return $this->belongsTo(\Modules\Indeks\Models\VillageIndexAssessments::class, 'assessment_id')->withTrashed(); }
}
