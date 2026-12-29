<?php

namespace Modules\Posyandu\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class BalitaFactory extends ModuleFactory
{
    protected $model = \Modules\Posyandu\Models\Balita::class;

    public function definition(): array { return ['tanggal_lahir' => now()->subMonths(20)->toDateString()] + parent::definition(); }
}
