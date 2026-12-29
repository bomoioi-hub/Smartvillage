<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    protected $table = 'modul';
    protected $primaryKey = 'kunci';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];
}
