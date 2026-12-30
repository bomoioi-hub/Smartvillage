<?php

namespace Modules\Kualitas\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class NilaiMutuFactory extends ModuleFactory
{
    protected $model = \Modules\Kualitas\Models\NilaiMutu::class;
}
