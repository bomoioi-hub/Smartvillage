<?php

namespace Modules\Hukum\Models;

use App\Modules\ModuleModel;

class Regulasi extends ModuleModel
{
    protected $table = 'regulasi';
    protected static bool $tenant = false;
    protected $hidden = ['sidik_teks'];
    protected $casts = [
        'tahun' => 'integer',
        'tanggal_berlaku' => 'date:Y-m-d',
        'status_diperiksa_pada' => 'date:Y-m-d',
        'versi_teks' => 'integer',
        'jumlah_ketentuan' => 'integer',
        'teks_dimuat_pada' => 'datetime',
    ];

    public function daftarKetentuan() { return $this->hasMany(\Modules\Hukum\Models\Ketentuan::class, 'regulasi_id'); }

    public function daftarHubunganRegulasi() { return $this->hasMany(\Modules\Hukum\Models\HubunganRegulasi::class, 'regulasi_id'); }
}
