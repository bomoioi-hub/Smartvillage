<?php

namespace App\Modules;

use Illuminate\Database\Eloquent\Factories\Factory;

/** Factory umum: nilai palsu disusun dari definisi kolom sehingga selalu selaras dengan skema. */
abstract class ModuleFactory extends Factory
{
    public function definition(): array
    {
        $r = app(ModuleManager::class)->forModel($this->model);
        $out = [];
        foreach ($r->fields as $n => $f) {
            if ($f->is('image', 'file', 'video', 'geo', 'json', 'hash') || (! $f->required && ! $f->system)) {
                continue;
            }
            $out[$n] = match ($f->type) {
                'fk' => fn () => app(ModuleManager::class)->resource($f->target)->model::factory()->create()->id,
                'enum' => $f->default ?? $this->faker->randomElement($f->options),
                'int' => str_contains($n, 'tahun') ? 2026 : ($f->default ?? $this->faker->numberBetween(1, 50)),
                'dec', 'dec4', 'qty' => $f->default ?? $this->faker->randomFloat(2, 1, 60),
                'money' => $f->default ?? $this->faker->numberBetween(1, 100) * 1000,
                'date' => now()->subDays($this->faker->numberBetween(1, 60))->toDateString(),
                'datetime' => now()->subHours($this->faker->numberBetween(1, 200)),
                'time' => '08:00', 'bool' => (bool) $f->default,
                'lat' => 3.5, 'lng' => 98.6,
                default => ($f->unique ? strtoupper($this->faker->unique()->bothify('??######')) : $this->faker->words(2, true)),
            };
            if ($n === 'kode_lacak') {
                unset($out[$n]);
            }
        }

        return $out;
    }
}
