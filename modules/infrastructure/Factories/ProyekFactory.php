<?php

namespace Modules\Infrastructure\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ProyekFactory extends ModuleFactory
{
    protected $model = \Modules\Infrastructure\Models\Proyek::class;
}
