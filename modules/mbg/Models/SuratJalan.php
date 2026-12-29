<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class SuratJalan extends ModuleModel
{
    protected $table = 'surat_jalan';
    protected $casts = [
        'jumlah_porsi' => 'integer',
        'jam_berangkat' => 'datetime',
        'jam_diterima' => 'datetime',
        'target_tiba' => 'datetime',
        'porsi_diterima' => 'integer',
        'suhu_terima' => 'float',
    ];

    public function produksi() { return $this->belongsTo(\Modules\Mbg\Models\Produksi::class, 'produksi_id')->withTrashed(); }

    public function sekolah() { return $this->belongsTo(\Modules\Education\Models\Sekolah::class, 'sekolah_id')->withTrashed(); }

    public function daftarEvaluasiMbg() { return $this->hasMany(\Modules\Mbg\Models\EvaluasiMbg::class, 'surat_jalan_id'); }
}
