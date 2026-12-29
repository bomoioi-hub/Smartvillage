<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $guarded = ['id'];
    
    protected $casts = ['dibaca_pada' => 'datetime'];

    public function village() { return $this->belongsTo(Village::class); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
