<?php

namespace Modules\Infrastructure\Models;

use App\Modules\ModuleModel;

class Proyek extends ModuleModel
{
    protected $table = 'proyek';
    protected $casts = [
        'tahun_anggaran' => 'integer',
        'anggaran' => 'float',
        'realisasi' => 'float',
        'mulai' => 'date:Y-m-d',
        'target_selesai' => 'date:Y-m-d',
        'tanggal_selesai' => 'date:Y-m-d',
        'progres_fisik' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarProgresProyek() { return $this->hasMany(\Modules\Infrastructure\Models\ProgresProyek::class, 'proyek_id'); }

    public function daftarPengawasanProyek() { return $this->hasMany(\Modules\Infrastructure\Models\PengawasanProyek::class, 'proyek_id'); }
}
