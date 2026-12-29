<?php

namespace Modules\Pos\Models;

use App\Modules\ModuleModel;

class ShiftKasir extends ModuleModel
{
    protected $table = 'shift_kasir';
    protected $casts = [
        'dibuka_pada' => 'datetime',
        'ditutup_pada' => 'datetime',
        'kas_awal' => 'float',
        'kas_sistem' => 'float',
        'kas_fisik' => 'float',
        'selisih' => 'float',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function daftarPenjualan() { return $this->hasMany(\Modules\Pos\Models\Penjualan::class, 'shift_kasir_id'); }
}
