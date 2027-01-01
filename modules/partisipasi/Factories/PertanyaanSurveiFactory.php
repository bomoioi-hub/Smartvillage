<?php

namespace Modules\Partisipasi\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class PertanyaanSurveiFactory extends ModuleFactory
{
    protected $model = \Modules\Partisipasi\Models\PertanyaanSurvei::class;

    public function definition(): array { return ['pilihan' => "Baik\nCukup\nKurang"] + parent::definition(); }
}
