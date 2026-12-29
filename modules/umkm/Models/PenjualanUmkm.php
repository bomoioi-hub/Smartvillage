<?php

namespace Modules\Umkm\Models;

use App\Modules\ModuleModel;

class PenjualanUmkm extends ModuleModel
{
    protected $table = 'penjualan_umkm';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'kontak_pembeli' => 'encrypted',
        'jumlah' => 'float',
        'harga' => 'float',
        'total' => 'float',
    ];

    public function produkUmkm() { return $this->belongsTo(\Modules\Umkm\Models\ProdukUmkm::class, 'produk_umkm_id')->withTrashed(); }
}
