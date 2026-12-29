<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class Dapur extends ModuleModel
{
    protected $table = 'dapur';
    protected $casts = [
        'kapasitas_porsi' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarPetugasDapur() { return $this->hasMany(\Modules\Mbg\Models\PetugasDapur::class, 'dapur_id'); }

    public function daftarPenerimaanBahan() { return $this->hasMany(\Modules\Mbg\Models\PenerimaanBahan::class, 'dapur_id'); }

    public function daftarProduksi() { return $this->hasMany(\Modules\Mbg\Models\Produksi::class, 'dapur_id'); }
}
