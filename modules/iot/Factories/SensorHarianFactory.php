<?php

namespace Modules\Iot\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class SensorHarianFactory extends ModuleFactory
{
    protected $model = \Modules\Iot\Models\SensorHarian::class;
}
