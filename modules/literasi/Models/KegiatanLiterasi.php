<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class KegiatanLiterasi extends ModuleModel
{
    protected $table = 'kegiatan_literasi';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'peserta_laki' => 'integer',
        'peserta_perempuan' => 'integer',
    ];
}
