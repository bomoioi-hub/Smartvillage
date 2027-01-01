<?php

namespace Modules\Partisipasi\Models;

use App\Modules\ModuleModel;

class MusyawarahDesa extends ModuleModel
{
    protected $table = 'musyawarah_desa';
    protected $casts = [
        'waktu' => 'datetime',
        'hadir_laki' => 'integer',
        'hadir_perempuan' => 'integer',
        'publik' => 'boolean',
    ];

    public function notulen() { return $this->belongsTo(\Modules\Administrasi\Models\Notulen::class, 'notulen_id')->withTrashed(); }
}
