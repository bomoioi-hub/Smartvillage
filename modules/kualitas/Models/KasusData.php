<?php

namespace Modules\Kualitas\Models;

use App\Modules\ModuleModel;

class KasusData extends ModuleModel
{
    protected $table = 'kasus_data';
    protected $casts = [
        'petugas_id' => 'integer',
        'tenggat' => 'date:Y-m-d',
        'nilai_usulan' => 'encrypted',
        'selesai_pada' => 'datetime',
    ];

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }

    public function duplikat() { return $this->belongsTo(\Modules\Kualitas\Models\DugaanDuplikat::class, 'duplikat_id')->withTrashed(); }

    public function daftarRiwayatKasus() { return $this->hasMany(\Modules\Kualitas\Models\RiwayatKasus::class, 'kasus_id'); }

    public function daftarBuktiKasus() { return $this->hasMany(\Modules\Kualitas\Models\BuktiKasus::class, 'kasus_id'); }
}
