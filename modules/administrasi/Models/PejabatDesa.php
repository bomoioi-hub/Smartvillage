<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class PejabatDesa extends ModuleModel
{
    protected $table = 'pejabat_desa';
    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tanggal_sk' => 'date:Y-m-d',
        'akhir_jabatan' => 'date:Y-m-d',
        'boleh_tanda_tangan' => 'boolean',
        'aktif' => 'boolean',
    ];

    public function daftarRiwayatJabatan() { return $this->hasMany(\Modules\Administrasi\Models\RiwayatJabatan::class, 'pejabat_desa_id'); }
}
