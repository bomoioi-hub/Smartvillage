<?php

namespace Modules\Education\Models;

use App\Modules\ModuleModel;

class Sekolah extends ModuleModel
{
    protected $table = 'sekolah';
    protected $casts = [
        'penerima_mbg' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarKelasAgregat() { return $this->hasMany(\Modules\Education\Models\KelasAgregat::class, 'sekolah_id'); }

    public function daftarJadwalMakan() { return $this->hasMany(\Modules\Education\Models\JadwalMakan::class, 'sekolah_id'); }
}
