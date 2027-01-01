<?php

namespace Modules\Partisipasi\Models;

use App\Modules\ModuleModel;

class JawabanSurvei extends ModuleModel
{
    protected $table = 'jawaban_survei';
    protected $casts = [
        'isi' => 'array',
    ];

    public function survei() { return $this->belongsTo(\Modules\Partisipasi\Models\Survei::class, 'survei_id')->withTrashed(); }
}
