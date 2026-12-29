<?php

namespace Modules\FoodStorage\Models;

use App\Modules\ModuleModel;

class MutasiStok extends ModuleModel
{
    protected $table = 'mutasi_stok';
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah' => 'float',
        'saldo' => 'float',
        'harga' => 'float',
    ];

    public function gudang() { return $this->belongsTo(\Modules\FoodStorage\Models\Gudang::class, 'gudang_id')->withTrashed(); }

    public function komoditas() { return $this->belongsTo(\Modules\Referensi\Models\Komoditas::class, 'komoditas_id')->withTrashed(); }

    public function batch() { return $this->belongsTo(\Modules\FoodStorage\Models\BatchStok::class, 'batch_id')->withTrashed(); }

    public function mitra() { return $this->belongsTo(\Modules\FoodStorage\Models\MitraLumbung::class, 'mitra_id')->withTrashed(); }
}
