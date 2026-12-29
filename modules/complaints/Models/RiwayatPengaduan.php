<?php

namespace Modules\Complaints\Models;

use App\Modules\ModuleModel;

class RiwayatPengaduan extends ModuleModel
{
    protected $table = 'riwayat_pengaduan';
    protected $casts = [
        'publik' => 'boolean',
    ];

    public function pengaduan() { return $this->belongsTo(\Modules\Complaints\Models\Pengaduan::class, 'pengaduan_id')->withTrashed(); }
}
