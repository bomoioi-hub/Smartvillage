<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsAssessmentDetails extends ModuleModel
{
    protected $table = 'sdgs_assessment_details';
    protected $casts = [
        'nilai' => 'float',
        'target' => 'float',
        'skor' => 'float',
        'tidak_berlaku' => 'boolean',
    ];

    public function assessment() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsAssessments::class, 'assessment_id')->withTrashed(); }

    public function indicator() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsIndicators::class, 'indicator_id')->withTrashed(); }
}
