<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class JenisSurat extends ModuleModel
{
    protected $table = 'jenis_surat';
    protected $casts = [
        'masa_berlaku_hari' => 'integer',
        'portal' => 'boolean',
        'aktif' => 'boolean',
    ];

    public function daftarSuratDesa() { return $this->hasMany(\Modules\Administrasi\Models\SuratDesa::class, 'jenis_surat_id'); }
}
