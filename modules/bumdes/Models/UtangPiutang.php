<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class UtangPiutang extends ModuleModel
{
    protected $table = 'utang_piutang';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jatuh_tempo' => 'date:Y-m-d',
        'jumlah' => 'float',
        'terbayar' => 'float',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function mitra() { return $this->belongsTo(\Modules\Bumdes\Models\MitraBumdes::class, 'mitra_id')->withTrashed(); }
}
