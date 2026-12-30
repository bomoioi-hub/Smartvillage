<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsAssessments extends ModuleModel
{
    protected $table = 'sdgs_assessments';
    protected $casts = [
        'tahun' => 'integer',
        'skor' => 'float',
        'cakupan' => 'float',
        'final' => 'boolean',
        'dihitung_pada' => 'datetime',
    ];

    public function versi() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsIndicatorVersions::class, 'versi_id')->withTrashed(); }

    public function daftarSdgsAssessmentDetails() { return $this->hasMany(\Modules\Sdgs\Models\SdgsAssessmentDetails::class, 'assessment_id'); }

    public function daftarSdgsScores() { return $this->hasMany(\Modules\Sdgs\Models\SdgsScores::class, 'assessment_id'); }

    public function daftarSdgsEvidence() { return $this->hasMany(\Modules\Sdgs\Models\SdgsEvidence::class, 'assessment_id'); }

    public function daftarSdgsVerifications() { return $this->hasMany(\Modules\Sdgs\Models\SdgsVerifications::class, 'assessment_id'); }
}
