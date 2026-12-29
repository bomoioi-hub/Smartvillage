<?php

namespace Modules\Education\Models;

use App\Modules\ModuleModel;

class KelasAgregat extends ModuleModel
{
    protected $table = 'kelas_agregat';
    protected $casts = [
        'siswa_laki' => 'integer',
        'siswa_perempuan' => 'integer',
    ];

    public function sekolah() { return $this->belongsTo(\Modules\Education\Models\Sekolah::class, 'sekolah_id')->withTrashed(); }
}
