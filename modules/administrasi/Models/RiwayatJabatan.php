<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class RiwayatJabatan extends ModuleModel
{
    protected $table = 'riwayat_jabatan';
    protected $casts = [
        'mulai' => 'date:Y-m-d',
        'selesai' => 'date:Y-m-d',
    ];

    public function pejabatDesa() { return $this->belongsTo(\Modules\Administrasi\Models\PejabatDesa::class, 'pejabat_desa_id')->withTrashed(); }
}
