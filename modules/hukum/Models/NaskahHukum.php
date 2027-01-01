<?php

namespace Modules\Hukum\Models;

use App\Modules\ModuleModel;

class NaskahHukum extends ModuleModel
{
    protected $table = 'naskah_hukum';
    protected $casts = [
        'diperiksa_pada' => 'datetime',
        'ditinjau_pada' => 'datetime',
    ];

    public function produkHukum() { return $this->belongsTo(\Modules\Administrasi\Models\ProdukHukum::class, 'produk_hukum_id')->withTrashed(); }

    public function daftarTemuanHukum() { return $this->hasMany(\Modules\Hukum\Models\TemuanHukum::class, 'naskah_hukum_id'); }
}
