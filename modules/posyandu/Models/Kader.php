<?php

namespace Modules\Posyandu\Models;

use App\Modules\ModuleModel;

class Kader extends ModuleModel
{
    protected $table = 'kader';
    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function posyandu() { return $this->belongsTo(\Modules\Posyandu\Models\Posyandu::class, 'posyandu_id')->withTrashed(); }
}
