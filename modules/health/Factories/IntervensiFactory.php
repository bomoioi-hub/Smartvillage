<?php

namespace Modules\Health\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class IntervensiFactory extends ModuleFactory
{
    protected $model = \Modules\Health\Models\Intervensi::class;
}
