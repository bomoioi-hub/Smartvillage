<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class PetugasDapur extends ModuleModel
{
    protected $table = 'petugas_dapur';
    protected $casts = [
    ];

    public function dapur() { return $this->belongsTo(\Modules\Mbg\Models\Dapur::class, 'dapur_id')->withTrashed(); }

    public function daftarProduksi() { return $this->hasMany(\Modules\Mbg\Models\Produksi::class, 'petugas_dapur_id'); }
}
