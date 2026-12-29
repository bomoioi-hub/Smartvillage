<?php

namespace Modules\Bumdes\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PembelianFactory extends ModuleFactory
{
    protected $model = \Modules\Bumdes\Models\Pembelian::class;
}
