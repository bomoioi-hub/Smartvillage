<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class GuruSekolah extends ModuleModel
{
    protected $table = 'guru_sekolah';
    protected $casts = [
        'kontak' => 'encrypted',
        'aktif' => 'boolean',
    ];

    public function sekolah() { return $this->belongsTo(\Modules\Education\Models\Sekolah::class, 'sekolah_id')->withTrashed(); }
}
