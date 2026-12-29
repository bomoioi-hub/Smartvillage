<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class MutasiProduk extends ModuleModel
{
    protected $table = 'mutasi_produk';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah' => 'float',
        'saldo' => 'float',
        'nilai' => 'float',
    ];

    public function produk() { return $this->belongsTo(\Modules\Bumdes\Models\Produk::class, 'produk_id')->withTrashed(); }
}
