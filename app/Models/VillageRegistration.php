<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageRegistration extends Model
{
    protected $connection = 'mysql';
    protected $table = 'village_registrations';
    protected $guarded = ['id'];
    protected $casts = [];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public const STATUS = ['draft' => 'Draft', 'menunggu_verifikasi' => 'Menunggu verifikasi', 'perlu_perbaikan' => 'Perlu perbaikan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'nonaktif' => 'Nonaktif'];

    public function region() { return $this->belongsTo(Region::class); }
    public function village() { return $this->belongsTo(Village::class); }
    public function logs() { return $this->hasMany(VillageRegistrationLog::class, 'registration_id')->latest('id'); }
}
