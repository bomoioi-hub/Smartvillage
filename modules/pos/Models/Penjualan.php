<?php

namespace Modules\Pos\Models;

use App\Modules\ModuleModel;

class Penjualan extends ModuleModel
{
    protected $table = 'penjualan';
    protected $casts = [
        'tanggal' => 'datetime',
        'subtotal' => 'float',
        'diskon' => 'float',
        'total' => 'float',
        'hpp' => 'float',
        'dibayar' => 'float',
        'kembali' => 'float',
        'disetujui_oleh' => 'integer',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function shiftKasir() { return $this->belongsTo(\Modules\Pos\Models\ShiftKasir::class, 'shift_kasir_id')->withTrashed(); }

    public function pelanggan() { return $this->belongsTo(\Modules\Bumdes\Models\MitraBumdes::class, 'pelanggan_id')->withTrashed(); }

    public function daftarPenjualanItem() { return $this->hasMany(\Modules\Pos\Models\PenjualanItem::class, 'penjualan_id'); }
}
