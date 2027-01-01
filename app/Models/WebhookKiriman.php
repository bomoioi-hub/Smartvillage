<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookKiriman extends Model
{
    protected $table = 'webhook_kiriman';
    protected $guarded = ['id'];
    protected $casts = ['isi' => 'array', 'coba_pada' => 'datetime'];

    public function webhook() { return $this->belongsTo(Webhook::class); }
}
