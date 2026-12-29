<?php

namespace Modules\FoodStorage\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class GudangFactory extends ModuleFactory
{
    protected $model = \Modules\FoodStorage\Models\Gudang::class;
}
