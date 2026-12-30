<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsGoals extends ModuleModel
{
    protected $table = 'sdgs_goals';
    protected static bool $tenant = false;
    protected $casts = [
        'nomor' => 'integer',
        'bobot' => 'float',
    ];

    public function versi() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsIndicatorVersions::class, 'versi_id')->withTrashed(); }

    public function daftarSdgsIndicators() { return $this->hasMany(\Modules\Sdgs\Models\SdgsIndicators::class, 'goal_id'); }

    public function daftarSdgsScores() { return $this->hasMany(\Modules\Sdgs\Models\SdgsScores::class, 'goal_id'); }
}
