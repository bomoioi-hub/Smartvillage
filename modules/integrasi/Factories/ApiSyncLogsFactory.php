<?php

namespace Modules\Integrasi\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ApiSyncLogsFactory extends ModuleFactory
{
    protected $model = \Modules\Integrasi\Models\ApiSyncLogs::class;
}
