<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class PemeliharaanAset extends ModuleModel
{
    protected $table = 'pemeliharaan_aset';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'biaya' => 'float',
    ];

    public function asetBumdes() { return $this->belongsTo(\Modules\Bumdes\Models\AsetBumdes::class, 'aset_bumdes_id')->withTrashed(); }
}
