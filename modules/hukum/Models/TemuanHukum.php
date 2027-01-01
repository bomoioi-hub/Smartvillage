<?php

namespace Modules\Hukum\Models;

use App\Modules\ModuleModel;

class TemuanHukum extends ModuleModel
{
    protected $table = 'temuan_hukum';
    protected $casts = [
        'kemiripan' => 'float',
        'diputus_oleh' => 'integer',
    ];

    public function naskahHukum() { return $this->belongsTo(\Modules\Hukum\Models\NaskahHukum::class, 'naskah_hukum_id')->withTrashed(); }

    public function ketentuan() { return $this->belongsTo(\Modules\Hukum\Models\Ketentuan::class, 'ketentuan_id')->withTrashed(); }
}
