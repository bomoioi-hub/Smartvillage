<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class Pembelian extends ModuleModel
{
    protected $table = 'pembelian';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'total' => 'float',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function mitra() { return $this->belongsTo(\Modules\Bumdes\Models\MitraBumdes::class, 'mitra_id')->withTrashed(); }

    public function daftarPembelianItem() { return $this->hasMany(\Modules\Bumdes\Models\PembelianItem::class, 'pembelian_id'); }
}
