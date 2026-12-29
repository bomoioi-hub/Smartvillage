<?php

namespace Modules\FoodStorage\Models;

use App\Modules\ModuleModel;

class BatchStok extends ModuleModel
{
    protected $table = 'batch_stok';
    protected $casts = [
        'tanggal_masuk' => 'date:Y-m-d',
        'kedaluwarsa' => 'date:Y-m-d',
        'jumlah_awal' => 'float',
        'sisa' => 'float',
        'harga_beli' => 'float',
    ];

    public function gudang() { return $this->belongsTo(\Modules\FoodStorage\Models\Gudang::class, 'gudang_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }

    public function mitra() { return $this->belongsTo(\Modules\FoodStorage\Models\MitraLumbung::class, 'mitra_id')->withTrashed(); }

    public function panen() { return $this->belongsTo(\Modules\Farming\Models\Panen::class, 'panen_id')->withTrashed(); }

    public function daftarMutasiStok() { return $this->hasMany(\Modules\FoodStorage\Models\MutasiStok::class, 'batch_id'); }
}
