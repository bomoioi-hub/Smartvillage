<?php

namespace Modules\Farming\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PetaniFactory extends ModuleFactory
{
    protected $model = \Modules\Farming\Models\Petani::class;
}
