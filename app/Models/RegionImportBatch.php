<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionImportBatch extends Model
{
    protected $connection = 'mysql';
    protected $table = 'region_import_batches';
    protected $guarded = ['id'];
    protected $casts = ['ringkasan' => 'array', 'diputuskan_pada' => 'datetime'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function version() { return $this->belongsTo(RegionVersion::class); }
}
