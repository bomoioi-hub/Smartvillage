<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class MenuMbg extends ModuleModel
{
    protected $table = 'menu_mbg';
    protected $casts = [
    ];

    public function daftarMenuBahan() { return $this->hasMany(\Modules\Mbg\Models\MenuBahan::class, 'menu_mbg_id'); }

    public function daftarProduksi() { return $this->hasMany(\Modules\Mbg\Models\Produksi::class, 'menu_mbg_id'); }
}
