<?php

namespace Modules\Kualitas\Models;

use App\Modules\ModuleModel;

class NilaiMutu extends ModuleModel
{
    protected $table = 'nilai_mutu';
    protected $casts = [
        'completeness' => 'float',
        'accuracy' => 'float',
        'consistency' => 'float',
        'uniqueness' => 'float',
        'validity' => 'float',
        'timeliness' => 'float',
        'skor' => 'float',
        'bobot_terukur' => 'float',
        'jumlah_data' => 'integer',
        'dihitung_pada' => 'datetime',
    ];

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }
}
