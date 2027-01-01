<?php

namespace Modules\Partisipasi\Models;

use App\Modules\ModuleModel;

class PertanyaanSurvei extends ModuleModel
{
    protected $table = 'pertanyaan_survei';
    protected $casts = [
        'urutan' => 'integer',
        'wajib' => 'boolean',
    ];

    public function survei() { return $this->belongsTo(\Modules\Partisipasi\Models\Survei::class, 'survei_id')->withTrashed(); }

    /** @return list<string> */
    public function daftarPilihan(): array { return array_values(array_filter(array_map('trim', explode("\n", (string) $this->pilihan)), 'strlen')); }
}
