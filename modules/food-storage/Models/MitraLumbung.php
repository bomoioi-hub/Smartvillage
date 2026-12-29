<?php

namespace Modules\FoodStorage\Models;

use App\Modules\ModuleModel;

class MitraLumbung extends ModuleModel
{
    protected $table = 'mitra_lumbung';
    protected $casts = [
    ];

    public function petani() { return $this->belongsTo(\Modules\Farming\Models\Petani::class, 'petani_id')->withTrashed(); }

    public function daftarBatchStok() { return $this->hasMany(\Modules\FoodStorage\Models\BatchStok::class, 'mitra_id'); }

    public function daftarMutasiStok() { return $this->hasMany(\Modules\FoodStorage\Models\MutasiStok::class, 'mitra_id'); }
}
