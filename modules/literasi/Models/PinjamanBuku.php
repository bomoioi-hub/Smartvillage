<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class PinjamanBuku extends ModuleModel
{
    protected $table = 'pinjaman_buku';
    protected $casts = [
        'tanggal_pinjam' => 'date:Y-m-d',
        'jatuh_tempo' => 'date:Y-m-d',
        'tanggal_kembali' => 'date:Y-m-d',
    ];

    public function bukuPustaka() { return $this->belongsTo(\Modules\Literasi\Models\BukuPustaka::class, 'buku_pustaka_id')->withTrashed(); }

    public function anggotaPustaka() { return $this->belongsTo(\Modules\Literasi\Models\AnggotaPustaka::class, 'anggota_pustaka_id')->withTrashed(); }
}
