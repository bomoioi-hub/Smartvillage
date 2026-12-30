<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionVersion extends Model
{
    protected $connection = 'mysql';
    protected $table = 'region_versions';
    protected $guarded = ['id'];
    protected $casts = ['rincian' => 'array', 'diterapkan_pada' => 'datetime'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function pemutus() { return $this->belongsTo(User::class, 'disetujui_oleh')->withTrashed(); }
}
