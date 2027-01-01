<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class UsulanPenduduk extends ModuleModel
{
    protected $table = 'usulan_penduduk';
    protected $casts = [
        'nik' => 'encrypted',
        'tanggal_lahir' => 'date:Y-m-d',
        'tanggal_peristiwa' => 'date:Y-m-d',
        'diputus_oleh' => 'integer',
        'diputus_pada' => 'datetime',
    ];

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }

    public function keluarga() { return $this->belongsTo(\Modules\Kependudukan\Models\Keluarga::class, 'keluarga_id')->withTrashed(); }
}
