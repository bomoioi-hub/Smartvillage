<?php

namespace Modules\Health\Models;

use App\Modules\ModuleModel;

class Ibu extends ModuleModel
{
    protected $table = 'ibu';
    protected $casts = [
        'nama' => 'encrypted',
        'nik' => 'encrypted',
        'tanggal_lahir' => 'date:Y-m-d',
        'hpht' => 'date:Y-m-d',
        'perkiraan_lahir' => 'date:Y-m-d',
    ];

    public function posyandu() { return $this->belongsTo(\Modules\Posyandu\Models\Posyandu::class, 'posyandu_id')->withTrashed(); }

    public function daftarPemeriksaanIbu() { return $this->hasMany(\Modules\Health\Models\PemeriksaanIbu::class, 'ibu_id'); }

    public function daftarRujukan() { return $this->hasMany(\Modules\Health\Models\Rujukan::class, 'ibu_id'); }
}
