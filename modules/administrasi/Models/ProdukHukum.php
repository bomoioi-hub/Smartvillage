<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class ProdukHukum extends ModuleModel
{
    protected $table = 'produk_hukum';
    protected $casts = [
        'tahun' => 'integer',
        'tanggal_musyawarah' => 'date:Y-m-d',
        'tanggal_kesepakatan_bpd' => 'date:Y-m-d',
        'tanggal_evaluasi' => 'date:Y-m-d',
        'tanggal_ditetapkan' => 'date:Y-m-d',
        'tanggal_diundangkan' => 'date:Y-m-d',
        'dilaporkan_pada' => 'date:Y-m-d',
    ];
}
