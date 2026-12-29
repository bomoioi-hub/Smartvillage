<?php

namespace Modules\Health\Models;

use App\Modules\ModuleModel;

class Rujukan extends ModuleModel
{
    protected $table = 'rujukan';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];

    public function balita() { return $this->belongsTo(\Modules\Posyandu\Models\Balita::class, 'balita_id')->withTrashed(); }

    public function ibu() { return $this->belongsTo(\Modules\Health\Models\Ibu::class, 'ibu_id')->withTrashed(); }

    public function fasilitasKesehatan() { return $this->belongsTo(\Modules\Health\Models\FasilitasKesehatan::class, 'fasilitas_kesehatan_id')->withTrashed(); }
}
