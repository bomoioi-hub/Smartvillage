<?php

namespace Modules\Peringatan\Models;

use App\Modules\ModuleModel;

class AturanPeringatan extends ModuleModel
{
    protected $table = 'aturan_peringatan';
    protected $casts = [
        'batas_informasi' => 'float',
        'batas_waspada' => 'float',
        'batas_siaga' => 'float',
        'batas_darurat' => 'float',
        'berturut' => 'integer',
        'menit_eskalasi' => 'integer',
        'aktif' => 'boolean',
    ];

    public function perangkat() { return $this->belongsTo(\Modules\Iot\Models\Perangkat::class, 'perangkat_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }

    public function daftarInsiden() { return $this->hasMany(\Modules\Peringatan\Models\Insiden::class, 'aturan_peringatan_id'); }
}
