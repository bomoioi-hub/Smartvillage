<?php

namespace Modules\Umkm\Models;

use App\Modules\ModuleModel;

class Umkm extends ModuleModel
{
    protected $table = 'umkm';
    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarProdukUmkm() { return $this->hasMany(\Modules\Umkm\Models\ProdukUmkm::class, 'umkm_id'); }
}
