<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_log';
    protected $guarded = ['id'];
    public $timestamps = false;
    protected $casts = ['perubahan' => 'array', 'created_at' => 'datetime'];

    public function village() { return $this->belongsTo(Village::class); }
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
