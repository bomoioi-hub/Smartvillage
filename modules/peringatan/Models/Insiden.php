<?php

namespace Modules\Peringatan\Models;

use App\Modules\ModuleModel;

class Insiden extends ModuleModel
{
    protected $table = 'insiden';
    protected $casts = [
        'mulai' => 'datetime',
        'lat' => 'float',
        'lng' => 'float',
        'publik' => 'boolean',
        'simulasi' => 'boolean',
        'nilai' => 'float',
        'eskalasi' => 'integer',
        'diterima_pada' => 'datetime',
        'selesai_pada' => 'datetime',
    ];

    public function aturanPeringatan() { return $this->belongsTo(\Modules\Peringatan\Models\AturanPeringatan::class, 'aturan_peringatan_id')->withTrashed(); }

    public function daftarRiwayatInsiden() { return $this->hasMany(\Modules\Peringatan\Models\RiwayatInsiden::class, 'insiden_id'); }
}
