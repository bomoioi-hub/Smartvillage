<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Saprodi extends ModuleModel
{
    protected $table = 'saprodi';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah' => 'float',
        'biaya' => 'float',
    ];

    public function tanam() { return $this->belongsTo(\Modules\Farming\Models\Tanam::class, 'tanam_id')->withTrashed(); }
}
