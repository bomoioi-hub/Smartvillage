<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class Bumdes extends ModuleModel
{
    protected $table = 'bumdes';
    protected $casts = [
        'tanggal_berdiri' => 'date:Y-m-d',
        'modal_awal' => 'float',
        'persen_pades' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarUnitUsaha() { return $this->hasMany(\Modules\Bumdes\Models\UnitUsaha::class, 'bumdes_id'); }

    public function daftarPengurusBumdes() { return $this->hasMany(\Modules\Bumdes\Models\PengurusBumdes::class, 'bumdes_id'); }
}
