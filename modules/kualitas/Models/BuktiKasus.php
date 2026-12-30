<?php

namespace Modules\Kualitas\Models;

use App\Modules\ModuleModel;

class BuktiKasus extends ModuleModel
{
    protected $table = 'bukti_kasus';
    protected $casts = [
    ];

    public function kasus() { return $this->belongsTo(\Modules\Kualitas\Models\KasusData::class, 'kasus_id')->withTrashed(); }
}
