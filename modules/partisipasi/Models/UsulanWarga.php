<?php

namespace Modules\Partisipasi\Models;

use App\Modules\ModuleModel;

class UsulanWarga extends ModuleModel
{
    protected $table = 'usulan_warga';
    protected $casts = [
        'pengusul' => 'encrypted',
        'kontak' => 'encrypted',
        'dukungan' => 'integer',
        'publik' => 'boolean',
    ];
}
