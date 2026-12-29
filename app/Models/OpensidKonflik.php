<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpensidKonflik extends Model
{
    protected $table = 'opensid_konflik';
    protected $guarded = ['id'];
    
    protected $casts = ['data_opensid' => 'array', 'data_lokal' => 'array'];

    public function village() { return $this->belongsTo(Village::class); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
