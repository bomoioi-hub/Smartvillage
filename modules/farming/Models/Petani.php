<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class Petani extends ModuleModel
{
    protected $table = 'petani';
    protected $casts = [
        'nik' => 'encrypted',
    ];

    public function kelompokTani() { return $this->belongsTo(\Modules\Farming\Models\KelompokTani::class, 'kelompok_tani_id')->withTrashed(); }

    public function daftarLahan() { return $this->hasMany(\Modules\Farming\Models\Lahan::class, 'petani_id'); }
}
