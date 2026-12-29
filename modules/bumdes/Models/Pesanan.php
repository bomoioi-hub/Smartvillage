<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class Pesanan extends ModuleModel
{
    protected $table = 'pesanan';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'telepon' => 'encrypted',
        'alamat_kirim' => 'encrypted',
        'jumlah' => 'float',
        'total' => 'float',
    ];

    public function produk() { return $this->belongsTo(\Modules\Bumdes\Models\Produk::class, 'produk_id')->withTrashed(); }
}
