<?php

namespace Modules\Peringatan\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class InsidenFactory extends ModuleFactory
{
    protected $model = \Modules\Peringatan\Models\Insiden::class;
}
