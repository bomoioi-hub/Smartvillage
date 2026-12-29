<?php

namespace Modules\Referensi\Models;

use App\Modules\ModuleModel;

class Komoditas extends ModuleModel
{
    protected $table = 'komoditas';
    protected static bool $tenant = false;
    protected $casts = [
        'umur_simpan_hari' => 'integer',
        'energi_kkal' => 'float',
        'protein_g' => 'float',
        'lemak_g' => 'float',
        'karbohidrat_g' => 'float',
    ];
}
