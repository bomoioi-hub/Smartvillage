<?php

namespace Modules\FoodSecurity\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class KonsumsiPanganFactory extends ModuleFactory
{
    protected $model = \Modules\FoodSecurity\Models\KonsumsiPangan::class;
}
