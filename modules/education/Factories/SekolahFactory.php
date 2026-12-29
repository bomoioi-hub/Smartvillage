<?php

namespace Modules\Education\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class SekolahFactory extends ModuleFactory
{
    protected $model = \Modules\Education\Models\Sekolah::class;
}
