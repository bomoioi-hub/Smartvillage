<?php

namespace Modules\Farming\Models;

use App\Modules\ModuleModel;

class KelompokTani extends ModuleModel
{
    protected $table = 'kelompok_tani';
    protected $casts = [
        'tahun_berdiri' => 'integer',
    ];

    public function daftarPetani() { return $this->hasMany(\Modules\Farming\Models\Petani::class, 'kelompok_tani_id'); }
}
