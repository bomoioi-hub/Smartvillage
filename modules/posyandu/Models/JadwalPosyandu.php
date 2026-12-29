<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class JadwalPosyandu extends ModuleModel
{
    protected $table = 'jadwal_posyandu';
    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function posyandu() { return $this->belongsTo(\Modules\Posyandu\Models\Posyandu::class, 'posyandu_id')->withTrashed(); }
}
