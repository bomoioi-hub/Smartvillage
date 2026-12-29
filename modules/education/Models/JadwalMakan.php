<?php

namespace Modules\Education\Models;

use App\Modules\ModuleModel;

class JadwalMakan extends ModuleModel
{
    protected $table = 'jadwal_makan';
    protected $casts = [
        'jumlah_porsi' => 'integer',
    ];

    public function sekolah() { return $this->belongsTo(\Modules\Education\Models\Sekolah::class, 'sekolah_id')->withTrashed(); }
}
