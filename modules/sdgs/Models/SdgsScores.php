<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsScores extends ModuleModel
{
    protected $table = 'sdgs_scores';
    protected $casts = [
        'skor' => 'float',
        'cakupan' => 'float',
        'terisi' => 'integer',
        'total' => 'integer',
    ];

    public function assessment() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsAssessments::class, 'assessment_id')->withTrashed(); }

    public function goal() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsGoals::class, 'goal_id')->withTrashed(); }
}
