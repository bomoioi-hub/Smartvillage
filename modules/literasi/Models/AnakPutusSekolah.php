<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class AnakPutusSekolah extends ModuleModel
{
    protected $table = 'anak_putus_sekolah';
    protected $casts = [
        'nama' => 'encrypted',
        'kontak_wali' => 'encrypted',
        'umur' => 'integer',
    ];
}
