<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    protected $table = 'webhook';
    protected $guarded = ['id'];
    protected $hidden = ['rahasia'];
    protected $casts = ['peristiwa' => 'array', 'rahasia' => 'encrypted', 'aktif' => 'boolean'];

    public function kiriman() { return $this->hasMany(WebhookKiriman::class); }
}
