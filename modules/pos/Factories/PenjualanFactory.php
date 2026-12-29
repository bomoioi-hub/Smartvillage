<?php

namespace Modules\Pos\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PenjualanFactory extends ModuleFactory
{
    protected $model = \Modules\Pos\Models\Penjualan::class;
}
