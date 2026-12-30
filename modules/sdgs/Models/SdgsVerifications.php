<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsVerifications extends ModuleModel
{
    protected $table = 'sdgs_verifications';
    protected $casts = [
        'waktu' => 'datetime',
        'skor' => 'float',
    ];

    public function assessment() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsAssessments::class, 'assessment_id')->withTrashed(); }
}
