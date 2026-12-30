<?php

namespace Modules\Kependudukan\Models;

use App\Modules\ModuleModel;

class RiwayatPenduduk extends ModuleModel
{
    protected $table = 'riwayat_penduduk';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }
}
