<?php

namespace Modules\Infrastructure\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PengawasanProyekFactory extends ModuleFactory
{
    protected $model = \Modules\Infrastructure\Models\PengawasanProyek::class;
}
