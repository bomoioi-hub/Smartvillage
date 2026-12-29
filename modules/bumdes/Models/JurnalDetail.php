<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class JurnalDetail extends ModuleModel
{
    protected $table = 'jurnal_detail';
    protected $casts = [
        'debit' => 'float',
        'kredit' => 'float',
    ];

    public function jurnal() { return $this->belongsTo(\Modules\Bumdes\Models\Jurnal::class, 'jurnal_id')->withTrashed(); }

    public function akun() { return $this->belongsTo(\Modules\Bumdes\Models\Akun::class, 'akun_id')->withTrashed(); }
}
