<?php

namespace Modules\Kependudukan\Factories;

use App\Modules\ModuleFactory;

/** Orang rekaan. NIK diawali 99, kode provinsi yang tidak pernah dipakai Kemendagri. */
class PendudukFactory extends ModuleFactory
{
    protected $model = \Modules\Kependudukan\Models\Penduduk::class;

    public function definition(): array
    {
        return ['external_id' => null, 'nik' => '99'.$this->faker->unique()->numerify('##############'), 'nama' => $this->faker->name(), 'jenis_kelamin' => $this->faker->randomElement(['L', 'P']), 'tanggal_lahir' => $this->faker->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d')] + parent::definition();
    }
}
