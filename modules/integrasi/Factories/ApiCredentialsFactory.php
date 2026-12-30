<?php

namespace Modules\Integrasi\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ApiCredentialsFactory extends ModuleFactory
{
    protected $model = \Modules\Integrasi\Models\ApiCredentials::class;
}
