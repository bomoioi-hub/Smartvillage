<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class Balita extends ModuleModel
{
    protected $table = 'balita';
    protected $casts = [
        'nama' => 'encrypted',
        'nik' => 'encrypted',
        'tanggal_lahir' => 'date:Y-m-d',
        'nama_ibu' => 'encrypted',
        'berat_lahir_kg' => 'float',
        'panjang_lahir_cm' => 'float',
    ];

    public function posyandu() { return $this->belongsTo(\Modules\Posyandu\Models\Posyandu::class, 'posyandu_id')->withTrashed(); }

    public function daftarPemeriksaanBalita() { return $this->hasMany(\Modules\Posyandu\Models\PemeriksaanBalita::class, 'balita_id'); }

    public function daftarImunisasi() { return $this->hasMany(\Modules\Posyandu\Models\Imunisasi::class, 'balita_id'); }

    public function daftarPmt() { return $this->hasMany(\Modules\Posyandu\Models\Pmt::class, 'balita_id'); }
}
