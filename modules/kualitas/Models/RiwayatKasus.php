<?php

namespace Modules\Kualitas\Models;

use App\Modules\ModuleModel;

class RiwayatKasus extends ModuleModel
{
    protected $table = 'riwayat_kasus';
    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function kasus() { return $this->belongsTo(\Modules\Kualitas\Models\KasusData::class, 'kasus_id')->withTrashed(); }
}
