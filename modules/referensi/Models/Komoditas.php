<?php

namespace Modules\Referensi\Models;

use App\Modules\ModuleModel;

class Komoditas extends ModuleModel
{
    protected $table = 'komoditas';
    protected static bool $tenant = false;
    protected $casts = [
        'umur_simpan_hari' => 'integer',
        'rendemen_persen' => 'float',
        'energi_kkal' => 'float',
        'protein_g' => 'float',
        'lemak_g' => 'float',
        'karbohidrat_g' => 'float',
    ];

    public function olahan() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'olahan_id')->withTrashed(); }

    public function daftarKomoditas() { return $this->hasMany(\Modules\Referensi\Models\Komoditas::class, 'olahan_id'); }
}
