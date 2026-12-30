<?php

namespace Modules\Integrasi\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ApiImportRowsFactory extends ModuleFactory
{
    protected $model = \Modules\Integrasi\Models\ApiImportRows::class;
}
