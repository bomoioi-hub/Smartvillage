<?php

namespace Modules\Kependudukan\Models;

use App\Modules\ModuleModel;

class Penduduk extends ModuleModel
{
    protected $table = 'penduduk';
    protected $hidden = ['nik_hash'];
    protected $casts = [
        'nik' => 'encrypted',
        'tanggal_lahir' => 'date:Y-m-d',
        'tanggal_perubahan' => 'date:Y-m-d',
        'diverifikasi_pada' => 'datetime',
    ];

    public function keluarga() { return $this->belongsTo(\Modules\Kependudukan\Models\Keluarga::class, 'keluarga_id')->withTrashed(); }

    public function daftarDokumenPenduduk() { return $this->hasMany(\Modules\Kependudukan\Models\DokumenPenduduk::class, 'penduduk_id'); }

    public function daftarRiwayatPenduduk() { return $this->hasMany(\Modules\Kependudukan\Models\RiwayatPenduduk::class, 'penduduk_id'); }
}
