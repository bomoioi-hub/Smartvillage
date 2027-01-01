<?php

namespace Modules\Hukum\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class KetentuanFactory extends ModuleFactory
{
    protected $model = \Modules\Hukum\Models\Ketentuan::class;
}
