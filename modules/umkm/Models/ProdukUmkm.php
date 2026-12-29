<?php

namespace Modules\Umkm\Models;

use App\Modules\ModuleModel;

class ProdukUmkm extends ModuleModel
{
    protected $table = 'produk_umkm';
    protected $casts = [
        'harga' => 'float',
        'stok' => 'float',
        'unggulan' => 'boolean',
        'tampil' => 'boolean',
    ];

    public function umkm() { return $this->belongsTo(\Modules\Umkm\Models\Umkm::class, 'umkm_id')->withTrashed(); }

    public function daftarPromosiUmkm() { return $this->hasMany(\Modules\Umkm\Models\PromosiUmkm::class, 'produk_umkm_id'); }

    public function daftarPenjualanUmkm() { return $this->hasMany(\Modules\Umkm\Models\PenjualanUmkm::class, 'produk_umkm_id'); }
}
