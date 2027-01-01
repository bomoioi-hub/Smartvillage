<?php

namespace Modules\Hukum\Models;

use App\Modules\ModuleModel;

class HubunganRegulasi extends ModuleModel
{
    protected $table = 'hubungan_regulasi';
    protected static bool $tenant = false;
    protected $casts = [
    ];

    public function regulasi() { return $this->belongsTo(\Modules\Hukum\Models\Regulasi::class, 'regulasi_id')->withTrashed(); }

    public function terhadap() { return $this->belongsTo(\Modules\Hukum\Models\Regulasi::class, 'terhadap_id')->withTrashed(); }
}
