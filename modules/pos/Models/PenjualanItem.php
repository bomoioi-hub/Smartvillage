<?php

namespace Modules\Pos\Models;

use App\Modules\ModuleModel;

class PenjualanItem extends ModuleModel
{
    protected $table = 'penjualan_item';
    protected $casts = [
        'jumlah' => 'float',
        'jumlah_retur' => 'float',
        'harga' => 'float',
        'harga_pokok' => 'float',
        'subtotal' => 'float',
    ];

    public function penjualan() { return $this->belongsTo(\Modules\Pos\Models\Penjualan::class, 'penjualan_id')->withTrashed(); }

    public function produk() { return $this->belongsTo(\Modules\Bumdes\Models\Produk::class, 'produk_id')->withTrashed(); }
}
