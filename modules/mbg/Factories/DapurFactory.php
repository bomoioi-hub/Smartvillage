<?php

namespace Modules\Mbg\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class DapurFactory extends ModuleFactory
{
    protected $model = \Modules\Mbg\Models\Dapur::class;

    public function definition(): array { return ['kapasitas_porsi' => 500] + parent::definition(); }
}
