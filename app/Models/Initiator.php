<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Profil inisiator. Biografi, foto, dan publikasi hanya diisi administrator dari data yang bersangkutan. */
class Initiator extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['tautan' => 'array', 'aktif' => 'boolean'];

    public function lengkap(): string { return trim($this->gelar_depan.' '.$this->nama).($this->gelar_belakang ? ', '.$this->gelar_belakang : ''); }

    public static function daftar() { return static::where('aktif', true)->orderBy('urutan')->get(); }
}
