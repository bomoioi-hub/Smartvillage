<?php

namespace Modules\Umkm\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class UmkmFactory extends ModuleFactory
{
    protected $model = \Modules\Umkm\Models\Umkm::class;
}
