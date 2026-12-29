<?php

namespace Modules\Posyandu\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class JadwalPosyanduFactory extends ModuleFactory
{
    protected $model = \Modules\Posyandu\Models\JadwalPosyandu::class;
}
