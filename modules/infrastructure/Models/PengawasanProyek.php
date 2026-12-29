<?php

namespace Modules\Infrastructure\Models;

use App\Modules\ModuleModel;

class PengawasanProyek extends ModuleModel
{
    protected $table = 'pengawasan_proyek';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function proyek() { return $this->belongsTo(\Modules\Infrastructure\Models\Proyek::class, 'proyek_id')->withTrashed(); }
}
