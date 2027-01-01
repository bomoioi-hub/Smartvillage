<?php

namespace Modules\Peringatan\Models;

use App\Modules\ModuleModel;

class RiwayatInsiden extends ModuleModel
{
    protected $table = 'riwayat_insiden';
    protected $casts = [
    ];

    public function insiden() { return $this->belongsTo(\Modules\Peringatan\Models\Insiden::class, 'insiden_id')->withTrashed(); }
}
