<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class PenerimaanBahan extends ModuleModel
{
    protected $table = 'penerimaan_bahan';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah_kg' => 'float',
        'harga_total' => 'float',
        'suhu_terima' => 'float',
    ];

    public function dapur() { return $this->belongsTo(\Modules\Mbg\Models\Dapur::class, 'dapur_id')->withTrashed(); }

    public function pemasokMbg() { return $this->belongsTo(\Modules\Mbg\Models\PemasokMbg::class, 'pemasok_mbg_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }
}
