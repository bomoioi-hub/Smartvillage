<?php

namespace Modules\Umkm\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ProdukUmkmFactory extends ModuleFactory
{
    protected $model = \Modules\Umkm\Models\ProdukUmkm::class;

    public function definition(): array { return ['stok' => 100] + parent::definition(); }
}
