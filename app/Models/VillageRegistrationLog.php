<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageRegistrationLog extends Model
{
    protected $connection = 'mysql';
    protected $table = 'village_registration_logs';
    protected $guarded = ['id'];
    protected $casts = [];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
