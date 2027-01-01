<?php

namespace Modules\Administrasi\Models;

use App\Modules\ModuleModel;

class SuratDesa extends ModuleModel
{
    protected $table = 'surat_desa';
    protected $hidden = ['data_isian', 'isi_terbit', 'sidik_isi', 'token', 'kode_lacak'];
    protected $casts = [
        'nik' => 'encrypted',
        'kontak' => 'encrypted',
        'data_isian' => 'encrypted:array',
        'tanggal' => 'date:Y-m-d',
        'nomor_urut' => 'integer',
        'tahun' => 'integer',
        'terbit_pada' => 'datetime',
        'berlaku_sampai' => 'date:Y-m-d',
        'verifikator_id' => 'integer',
        'penyetuju_id' => 'integer',
        'isi_terbit' => 'encrypted:array',
    ];

    public function jenisSurat() { return $this->belongsTo(\Modules\Administrasi\Models\JenisSurat::class, 'jenis_surat_id')->withTrashed(); }

    public function penduduk() { return $this->belongsTo(\Modules\Kependudukan\Models\Penduduk::class, 'penduduk_id')->withTrashed(); }

    public function daftarRiwayatSurat() { return $this->hasMany(\Modules\Administrasi\Models\RiwayatSurat::class, 'surat_desa_id'); }
}
