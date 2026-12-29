<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class PemasokMbg extends ModuleModel
{
    protected $table = 'pemasok_mbg';
    protected $casts = [
    ];

    public function daftarPenerimaanBahan() { return $this->hasMany(\Modules\Mbg\Models\PenerimaanBahan::class, 'pemasok_mbg_id'); }
}
