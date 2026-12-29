<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class Jurnal extends ModuleModel
{
    protected $table = 'jurnal';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'total' => 'float',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function daftarJurnalDetail() { return $this->hasMany(\Modules\Bumdes\Models\JurnalDetail::class, 'jurnal_id'); }
}
