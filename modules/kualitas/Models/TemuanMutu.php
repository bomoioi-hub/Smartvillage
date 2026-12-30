<?php

namespace Modules\Kualitas\Models;

use App\Modules\ModuleModel;

class TemuanMutu extends ModuleModel
{
    protected $table = 'temuan_mutu';
    protected $casts = [
    ];

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }

    public function keluarga() { return $this->belongsTo(\Modules\Kependudukan\Models\Keluarga::class, 'keluarga_id')->withTrashed(); }
}
