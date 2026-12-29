<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class KategoriProduk extends ModuleModel
{
    protected $table = 'kategori_produk';
    protected $casts = [
    ];

    public function daftarProduk() { return $this->hasMany(\Modules\Bumdes\Models\Produk::class, 'kategori_produk_id'); }
}
