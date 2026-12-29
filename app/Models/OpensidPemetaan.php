<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpensidPemetaan extends Model
{
    protected $table = 'opensid_pemetaan';
    protected $guarded = ['id'];
    
    protected $casts = [];

    public function village() { return $this->belongsTo(Village::class); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
