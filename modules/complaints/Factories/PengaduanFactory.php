<?php

namespace Modules\Complaints\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PengaduanFactory extends ModuleFactory
{
    protected $model = \Modules\Complaints\Models\Pengaduan::class;
}
