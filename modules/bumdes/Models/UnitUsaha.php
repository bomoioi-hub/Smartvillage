<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class UnitUsaha extends ModuleModel
{
    protected $table = 'unit_usaha';
    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function bumdes() { return $this->belongsTo(\Modules\Bumdes\Models\Bumdes::class, 'bumdes_id')->withTrashed(); }

    public function daftarProduk() { return $this->hasMany(\Modules\Bumdes\Models\Produk::class, 'unit_usaha_id'); }

    public function daftarPembelian() { return $this->hasMany(\Modules\Bumdes\Models\Pembelian::class, 'unit_usaha_id'); }

    public function daftarJurnal() { return $this->hasMany(\Modules\Bumdes\Models\Jurnal::class, 'unit_usaha_id'); }

    public function daftarUtangPiutang() { return $this->hasMany(\Modules\Bumdes\Models\UtangPiutang::class, 'unit_usaha_id'); }

    public function daftarAsetBumdes() { return $this->hasMany(\Modules\Bumdes\Models\AsetBumdes::class, 'unit_usaha_id'); }
}
