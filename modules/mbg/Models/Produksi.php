<?php

namespace Modules\Mbg\Models;

use App\Modules\ModuleModel;

class Produksi extends ModuleModel
{
    protected $table = 'produksi';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jam_mulai' => 'datetime',
        'jam_selesai' => 'datetime',
        'jam_siap' => 'datetime',
        'suhu_simpan' => 'float',
        'jumlah_porsi' => 'integer',
        'biaya_bahan' => 'float',
        'biaya_operasional' => 'float',
    ];

    public function dapur() { return $this->belongsTo(\Modules\Mbg\Models\Dapur::class, 'dapur_id')->withTrashed(); }

    public function menuMbg() { return $this->belongsTo(\Modules\Mbg\Models\MenuMbg::class, 'menu_mbg_id')->withTrashed(); }

    public function petugasDapur() { return $this->belongsTo(\Modules\Mbg\Models\PetugasDapur::class, 'petugas_dapur_id')->withTrashed(); }

    public function daftarSuratJalan() { return $this->hasMany(\Modules\Mbg\Models\SuratJalan::class, 'produksi_id'); }
}
