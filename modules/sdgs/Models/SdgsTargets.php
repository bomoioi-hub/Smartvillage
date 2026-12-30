<?php

namespace Modules\Sdgs\Models;

use App\Modules\ModuleModel;

class SdgsTargets extends ModuleModel
{
    protected $table = 'sdgs_targets';
    protected $casts = [
        'tahun' => 'integer',
        'target' => 'float',
    ];

    public function indicator() { return $this->belongsTo(\Modules\Sdgs\Models\SdgsIndicators::class, 'indicator_id')->withTrashed(); }
}
