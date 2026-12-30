<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionChange extends Model
{
    protected $connection = 'mysql';
    protected $table = 'region_changes';
    protected $guarded = ['id'];
    protected $casts = ['tanggal' => 'date'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function region() { return $this->belongsTo(Region::class); }
    public function terkait() { return $this->belongsTo(Region::class, 'terkait_id'); }
    public function version() { return $this->belongsTo(RegionVersion::class); }
}
