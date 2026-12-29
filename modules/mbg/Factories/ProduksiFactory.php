<?php

namespace Modules\Mbg\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ProduksiFactory extends ModuleFactory
{
    protected $model = \Modules\Mbg\Models\Produksi::class;
}
