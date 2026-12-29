<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Lahan extends ModuleModel
{
    protected $table = 'lahan';
    protected $casts = [
        'luas_ha' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function petani() { return $this->belongsTo(\Modules\Farming\Models\Petani::class, 'petani_id')->withTrashed(); }

    public function daftarTanam() { return $this->hasMany(\Modules\Farming\Models\Tanam::class, 'lahan_id'); }

    public function daftarHama() { return $this->hasMany(\Modules\Farming\Models\Hama::class, 'lahan_id'); }
}
