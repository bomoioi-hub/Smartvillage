<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class Akun extends ModuleModel
{
    protected $table = 'akun';
    protected $casts = [
    ];

    public function daftarJurnalDetail() { return $this->hasMany(\Modules\Bumdes\Models\JurnalDetail::class, 'akun_id'); }
}
