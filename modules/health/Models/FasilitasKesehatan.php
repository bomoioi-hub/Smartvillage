<?php

namespace Modules\Health\Models;

use App\Modules\ModuleModel;

class FasilitasKesehatan extends ModuleModel
{
    protected $table = 'fasilitas_kesehatan';
    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function daftarRujukan() { return $this->hasMany(\Modules\Health\Models\Rujukan::class, 'fasilitas_kesehatan_id'); }
}
