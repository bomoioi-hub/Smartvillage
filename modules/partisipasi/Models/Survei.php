<?php

namespace Modules\Partisipasi\Models;

use App\Modules\ModuleModel;

class Survei extends ModuleModel
{
    protected $table = 'survei';
    protected $casts = [
        'mulai' => 'date:Y-m-d',
        'sampai' => 'date:Y-m-d',
        'hasil_publik' => 'boolean',
    ];

    public function daftarPertanyaanSurvei() { return $this->hasMany(\Modules\Partisipasi\Models\PertanyaanSurvei::class, 'survei_id'); }

    public function daftarJawabanSurvei() { return $this->hasMany(\Modules\Partisipasi\Models\JawabanSurvei::class, 'survei_id'); }
}
