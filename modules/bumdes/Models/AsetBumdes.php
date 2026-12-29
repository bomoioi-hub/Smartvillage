<?php

namespace Modules\Bumdes\Models;

use App\Modules\ModuleModel;

class AsetBumdes extends ModuleModel
{
    protected $table = 'aset_bumdes';
    protected $casts = [
        'tanggal_perolehan' => 'date:Y-m-d',
        'nilai_perolehan' => 'float',
        'nilai_residu' => 'float',
        'umur_bulan' => 'integer',
        'akumulasi_penyusutan' => 'float',
    ];

    public function unitUsaha() { return $this->belongsTo(\Modules\Bumdes\Models\UnitUsaha::class, 'unit_usaha_id')->withTrashed(); }

    public function daftarPemeliharaanAset() { return $this->hasMany(\Modules\Bumdes\Models\PemeliharaanAset::class, 'aset_bumdes_id'); }
}
