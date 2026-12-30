<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpensidKoneksi extends Model
{
    protected $table = 'opensid_koneksi';
    protected $guarded = ['id'];
    protected $hidden = ['db_password'];
    protected $casts = ['db_password' => 'encrypted', 'aktif' => 'boolean', 'izin_individu' => 'boolean', 'terakhir_berhasil' => 'datetime'];

    public function village() { return $this->belongsTo(Village::class); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
