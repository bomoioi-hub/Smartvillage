<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpensidSinkron extends Model
{
    protected $table = 'opensid_sinkron';
    protected $guarded = ['id'];
    public $timestamps = false;
    protected $casts = ['rincian' => 'array', 'mulai' => 'datetime', 'selesai' => 'datetime'];

    public function village() { return $this->belongsTo(Village::class); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
