<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class PembelianItem extends ModuleModel
{
    protected $table = 'pembelian_item';
    protected $casts = [
        'jumlah' => 'float',
        'harga' => 'float',
        'subtotal' => 'float',
    ];

    public function pembelian() { return $this->belongsTo(\Modules\Bumdes\Models\Pembelian::class, 'pembelian_id')->withTrashed(); }

    public function produk() { return $this->belongsTo(\Modules\Bumdes\Models\Produk::class, 'produk_id')->withTrashed(); }
}
