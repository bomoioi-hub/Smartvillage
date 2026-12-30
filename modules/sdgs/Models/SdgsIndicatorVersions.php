<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsIndicatorVersions extends ModuleModel
{
    protected $table = 'sdgs_indicator_versions';
    protected static bool $tenant = false;
    protected $casts = [
        'tahun_mulai' => 'integer',
        'tahun_akhir' => 'integer',
        'terkunci' => 'boolean',
    ];

    public function daftarSdgsGoals() { return $this->hasMany(\Modules\Sdgs\Models\SdgsGoals::class, 'versi_id'); }

    public function daftarSdgsAssessments() { return $this->hasMany(\Modules\Sdgs\Models\SdgsAssessments::class, 'versi_id'); }
}
