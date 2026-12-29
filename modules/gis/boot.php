<?php

use App\Support\Geo;
use Modules\Gis\Models\ObjekPeta;

ObjekPeta::saving(function (ObjekPeta $o) {
    $o->luas_m2 = Geo::luas($o->geometri);
    $o->panjang_m = Geo::panjang($o->geometri);
});
