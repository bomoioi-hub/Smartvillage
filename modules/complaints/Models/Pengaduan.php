<?php

namespace Modules\Complaints\Models;

use App\Modules\ModuleModel;

class Pengaduan extends ModuleModel
{
    protected $table = 'pengaduan';
    protected $hidden = ['kode_lacak'];
    protected $casts = [
        'nama_pelapor' => 'encrypted',
        'kontak_pelapor' => 'encrypted',
        'lat' => 'float',
        'lng' => 'float',
        'penanggung_jawab_id' => 'integer',
        'tenggat' => 'date:Y-m-d',
        'selesai_pada' => 'datetime',
        'nilai' => 'integer',
    ];

    public function kategoriPengaduan() { return $this->belongsTo(\Modules\Complaints\Models\KategoriPengaduan::class, 'kategori_pengaduan_id')->withTrashed(); }

    public function daftarRiwayatPengaduan() { return $this->hasMany(\Modules\Complaints\Models\RiwayatPengaduan::class, 'pengaduan_id'); }
}
