<?php

namespace Modules\Pos\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class ShiftKasirFactory extends ModuleFactory
{
    protected $model = \Modules\Pos\Models\ShiftKasir::class;
}
