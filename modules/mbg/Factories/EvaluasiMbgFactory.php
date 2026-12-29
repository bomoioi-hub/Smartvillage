<?php

namespace Modules\Mbg\Factories;

use App\Modules\ModuleFactory;

/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */
class EvaluasiMbgFactory extends ModuleFactory
{
    protected $model = \Modules\Mbg\Models\EvaluasiMbg::class;

    public function definition(): array { return ['nilai_rasa' => 4, 'nilai_mutu' => 4, 'surat_jalan_id' => fn () => \Modules\Mbg\Models\SuratJalan::factory()->create()->id, 'sekolah_id' => fn ($a) => \Modules\Mbg\Models\SuratJalan::find($a['surat_jalan_id'])->sekolah_id] + parent::definition(); }
}
