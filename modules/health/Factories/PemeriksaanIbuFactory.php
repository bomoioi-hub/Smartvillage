<?php

namespace Modules\Health\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PemeriksaanIbuFactory extends ModuleFactory
{
    protected $model = \Modules\Health\Models\PemeriksaanIbu::class;
}
