<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class Produk extends ModuleModel
{
    protected $table = 'produk';
    protected $casts = [
        'harga_beli' => 'float',
        'harga_jual' => 'float',
        'stok' => 'float',
        'stok_minimum' => 'float',
        'tampil_katalog' => 'boolean',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function kategoriProduk() { return $this->belongsTo(\Modules\Bumdes\Models\KategoriProduk::class, 'kategori_produk_id')->withTrashed(); }

    public function daftarPembelianItem() { return $this->hasMany(\Modules\Bumdes\Models\PembelianItem::class, 'produk_id'); }

    public function daftarMutasiProduk() { return $this->hasMany(\Modules\Bumdes\Models\MutasiProduk::class, 'produk_id'); }

    public function daftarPesanan() { return $this->hasMany(\Modules\Bumdes\Models\Pesanan::class, 'produk_id'); }
}
