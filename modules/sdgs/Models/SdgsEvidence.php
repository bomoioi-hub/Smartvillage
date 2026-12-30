<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsEvidence extends ModuleModel
{
    protected $table = 'sdgs_evidence';
    protected $casts = [
    ];

    public function assessment() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsAssessments::class, 'assessment_id')->withTrashed(); }

    public function indicator() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsIndicators::class, 'indicator_id')->withTrashed(); }
}
