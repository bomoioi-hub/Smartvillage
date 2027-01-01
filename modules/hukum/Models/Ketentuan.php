<?php

namespace Modules\Hukum\Models;

use App\Modules\ModuleModel;

class Ketentuan extends ModuleModel
{
    protected $table = 'ketentuan';
    protected static bool $tenant = false;
    protected $hidden = ['sidik'];
    protected $casts = [
        'versi' => 'integer',
        'urutan' => 'integer',
    ];

    public function regulasi() { return $this->belongsTo(\Modules\Hukum\Models\Regulasi::class, 'regulasi_id')->withTrashed(); }

    public function daftarTemuanHukum() { return $this->hasMany(\Modules\Hukum\Models\TemuanHukum::class, 'ketentuan_id'); }
}
