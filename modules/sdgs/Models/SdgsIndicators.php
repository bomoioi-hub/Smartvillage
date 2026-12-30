<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsIndicators extends ModuleModel
{
    protected $table = 'sdgs_indicators';
    protected static bool $tenant = false;
    protected $casts = [
        'target' => 'float',
        'batas_terburuk' => 'float',
        'bobot' => 'float',
        'aktif' => 'boolean',
    ];

    public function goal() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsGoals::class, 'goal_id')->withTrashed(); }

    public function daftarSdgsAssessmentDetails() { return $this->hasMany(\Modules\Sdgs\Models\SdgsAssessmentDetails::class, 'indicator_id'); }

    public function daftarSdgsTargets() { return $this->hasMany(\Modules\Sdgs\Models\SdgsTargets::class, 'indicator_id'); }

    public function daftarSdgsEvidence() { return $this->hasMany(\Modules\Sdgs\Models\SdgsEvidence::class, 'indicator_id'); }
}
