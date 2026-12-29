<?php

namespace Modules\Farming\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class LahanFactory extends ModuleFactory
{
    protected $model = \Modules\Farming\Models\Lahan::class;

    public function definition(): array { return ['luas_ha' => 2] + parent::definition(); }
}
