<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class AsetDesa extends ModuleModel
{
    protected $table = 'aset_desa';
    protected $casts = [
        'tanggal_perolehan' => 'date:Y-m-d',
        'jumlah' => 'integer',
        'nilai' => 'float',
        'dihapus_tanggal' => 'date:Y-m-d',
    ];
}
