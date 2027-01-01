<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class RiwayatSurat extends ModuleModel
{
    protected $table = 'riwayat_surat';
    protected $casts = [
    ];

    public function suratDesa() { return $this->belongsTo(\Modules\Administrasi\Models\SuratDesa::class, 'surat_desa_id')->withTrashed(); }
}
