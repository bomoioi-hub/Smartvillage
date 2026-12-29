<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class MitraBumdes extends ModuleModel
{
    protected $table = 'mitra_bumdes';
    protected $casts = [
    ];

    public function daftarPembelian() { return $this->hasMany(\Modules\Bumdes\Models\Pembelian::class, 'mitra_id'); }

    public function daftarUtangPiutang() { return $this->hasMany(\Modules\Bumdes\Models\UtangPiutang::class, 'mitra_id'); }
}
