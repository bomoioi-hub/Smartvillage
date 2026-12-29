<?php

namespace Modules\FoodStorage\Models;

use App\Modules\ModuleModel;

class Gudang extends ModuleModel
{
    protected $table = 'gudang';
    protected $casts = [
        'kapasitas_kg' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarBatasStok() { return $this->hasMany(\Modules\FoodStorage\Models\BatasStok::class, 'gudang_id'); }

    public function daftarBatchStok() { return $this->hasMany(\Modules\FoodStorage\Models\BatchStok::class, 'gudang_id'); }

    public function daftarMutasiStok() { return $this->hasMany(\Modules\FoodStorage\Models\MutasiStok::class, 'gudang_id'); }
}
