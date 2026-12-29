<?php

namespace Modules\Umkm\Models;

use App\Modules\ModuleModel;

class PromosiUmkm extends ModuleModel
{
    protected $table = 'promosi_umkm';
    protected $casts = [
        'diskon_persen' => 'float',
        'mulai' => 'date:Y-m-d',
        'selesai' => 'date:Y-m-d',
    ];

    public function produkUmkm() { return $this->belongsTo(\Modules\Umkm\Models\ProdukUmkm::class, 'produk_umkm_id')->withTrashed(); }
}
