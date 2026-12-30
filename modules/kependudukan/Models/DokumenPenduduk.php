<?php

namespace Modules\Kependudukan\Models;

use App\Modules\ModuleModel;

class DokumenPenduduk extends ModuleModel
{
    protected $table = 'dokumen_penduduk';
    protected $casts = [
        'nomor' => 'encrypted',
        'tanggal_terbit' => 'date:Y-m-d',
        'simpan_sampai' => 'date:Y-m-d',
    ];

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }
}
