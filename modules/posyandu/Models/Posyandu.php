<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class Posyandu extends ModuleModel
{
    protected $table = 'posyandu';
    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarKader() { return $this->hasMany(\Modules\Posyandu\Models\Kader::class, 'posyandu_id'); }

    public function daftarJadwalPosyandu() { return $this->hasMany(\Modules\Posyandu\Models\JadwalPosyandu::class, 'posyandu_id'); }

    public function daftarBalita() { return $this->hasMany(\Modules\Posyandu\Models\Balita::class, 'posyandu_id'); }
}
