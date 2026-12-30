<?php

namespace Modules\Kependudukan\Models;

use App\Modules\ModuleModel;

class Keluarga extends ModuleModel
{
    protected $table = 'keluarga';
    protected $hidden = ['no_kk_hash'];
    protected $casts = [
        'no_kk' => 'encrypted',
    ];

    public function daftarPenduduk() { return $this->hasMany(\Modules\Kependudukan\Models\Penduduk::class, 'keluarga_id'); }
}
