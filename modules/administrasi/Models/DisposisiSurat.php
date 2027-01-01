<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class DisposisiSurat extends ModuleModel
{
    protected $table = 'disposisi_surat';
    protected $casts = [
        'tenggat' => 'date:Y-m-d',
    ];

    public function agendaSurat() { return $this->belongsTo(\Modules\Administrasi\Models\AgendaSurat::class, 'agenda_surat_id')->withTrashed(); }
}
