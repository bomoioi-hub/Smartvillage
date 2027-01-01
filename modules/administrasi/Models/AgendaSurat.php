<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class AgendaSurat extends ModuleModel
{
    protected $table = 'agenda_surat';
    protected $casts = [
        'nomor_agenda' => 'integer',
        'tanggal_agenda' => 'date:Y-m-d',
        'tanggal_surat' => 'date:Y-m-d',
        'ekspedisi_tanggal' => 'date:Y-m-d',
    ];

    public function daftarDisposisiSurat() { return $this->hasMany(\Modules\Administrasi\Models\DisposisiSurat::class, 'agenda_surat_id'); }
}
