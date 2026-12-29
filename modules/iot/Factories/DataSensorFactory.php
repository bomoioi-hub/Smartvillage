<?php

namespace Modules\Iot\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class DataSensorFactory extends ModuleFactory
{
    protected $model = \Modules\Iot\Models\DataSensor::class;
}
