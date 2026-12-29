<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class MenuBahan extends ModuleModel
{
    protected $table = 'menu_bahan';
    protected $casts = [
        'gram_per_porsi' => 'float',
    ];

    public function menuMbg() { return $this->belongsTo(\Modules\Mbg\Models\MenuMbg::class, 'menu_mbg_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
