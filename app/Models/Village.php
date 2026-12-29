<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    protected $connection = 'mysql';
    protected $fillable = ['region_id', 'slug', 'name', 'logo', 'head_name', 'address', 'phone', 'email', 'website', 'lat', 'lng', 'history', 'vision', 'mission', 'active'];
    protected $casts = ['active' => 'boolean', 'lat' => 'float', 'lng' => 'float'];

    public function region() { return $this->belongsTo(Region::class); }
    public function koneksi() { return $this->hasOne(OpensidKoneksi::class); }
}
