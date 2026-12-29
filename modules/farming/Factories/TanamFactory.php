<?php

namespace Modules\Farming\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class TanamFactory extends ModuleFactory
{
    protected $model = \Modules\Farming\Models\Tanam::class;

    public function definition(): array { return ['luas_tanam_ha' => 0.5] + parent::definition(); }
}
