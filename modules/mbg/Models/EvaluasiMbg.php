<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class EvaluasiMbg extends ModuleModel
{
    protected $table = 'evaluasi_mbg';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'nilai_rasa' => 'integer',
        'nilai_mutu' => 'integer',
        'sisa_porsi' => 'integer',
    ];

    public function suratJalan() { return $this->belongsTo(\Modules\Mbg\Models\SuratJalan::class, 'surat_jalan_id')->withTrashed(); }

    public function sekolah() { return $this->belongsTo(\Modules\Education\Models\Sekolah::class, 'sekolah_id')->withTrashed(); }
}
