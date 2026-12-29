<?php

namespace Modules\Infrastructure\Models;

use App\Modules\ModuleModel;

class ProgresProyek extends ModuleModel
{
    protected $table = 'progres_proyek';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'progres_fisik' => 'float',
        'realisasi_dana' => 'float',
    ];

    public function proyek() { return $this->belongsTo(\Modules\Infrastructure\Models\Proyek::class, 'proyek_id')->withTrashed(); }
}
