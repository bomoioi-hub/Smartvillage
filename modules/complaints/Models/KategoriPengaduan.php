<?php

namespace Modules\Complaints\Models;

use App\Modules\ModuleModel;

class KategoriPengaduan extends ModuleModel
{
    protected $table = 'kategori_pengaduan';
    protected $casts = [
        'target_hari' => 'integer',
    ];

    public function daftarPengaduan() { return $this->hasMany(\Modules\Complaints\Models\Pengaduan::class, 'kategori_pengaduan_id'); }
}
