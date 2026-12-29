<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Panen extends ModuleModel
{
    protected $table = 'panen';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah_kg' => 'float',
        'harga_kg' => 'float',
        'pendapatan' => 'float',
    ];

    public function tanam() { return $this->belongsTo(\Modules\Farming\Models\Tanam::class, 'tanam_id')->withTrashed(); }
}
