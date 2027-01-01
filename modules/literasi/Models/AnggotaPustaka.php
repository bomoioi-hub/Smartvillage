<?php

namespace Modules\Literasi\Models;

use App\Modules\ModuleModel;

class AnggotaPustaka extends ModuleModel
{
    protected $table = 'anggota_pustaka';
    protected $casts = [
        'nama' => 'encrypted',
        'kontak' => 'encrypted',
        'aktif' => 'boolean',
    ];

    public function daftarPinjamanBuku() { return $this->hasMany(\Modules\Literasi\Models\PinjamanBuku::class, 'anggota_pustaka_id'); }
}
