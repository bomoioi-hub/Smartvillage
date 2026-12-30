<?php

namespace Modules\Kependudukan\Factories;

use App\Modules\ModuleFactory;

/** Keluarga rekaan. Nomor KK diawali 99, kode provinsi yang tidak pernah dipakai Kemendagri. */
class KeluargaFactory extends ModuleFactory
{
    protected $model = \Modules\Kependudukan\Models\Keluarga::class;

    public function definition(): array { return ['external_id' => null, 'no_kk' => '99'.$this->faker->unique()->numerify('##############')] + parent::definition(); }
}
