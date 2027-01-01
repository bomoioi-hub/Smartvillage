<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class PendidikanNonformal extends ModuleModel
{
    protected $table = 'pendidikan_nonformal';
    protected $casts = [
        'peserta' => 'integer',
        'mulai' => 'date:Y-m-d',
        'selesai' => 'date:Y-m-d',
        'aktif' => 'boolean',
    ];
}
