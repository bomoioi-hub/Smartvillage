<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class BukuPustaka extends ModuleModel
{
    protected $table = 'buku_pustaka';
    protected $casts = [
        'tahun' => 'integer',
        'jumlah' => 'integer',
    ];

    public function daftarPinjamanBuku() { return $this->hasMany(\Modules\Literasi\Models\PinjamanBuku::class, 'buku_pustaka_id'); }
}
