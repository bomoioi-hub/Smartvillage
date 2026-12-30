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
        $hari = 60;
        foreach ($r->fields as $n => $f) {
            if ($f->is('hash') || (! $f->required && (! $f->system || $f->is('image', 'file', 'video', 'geo', 'json')))) {
                continue;
            }
            $out[$n] = match ($f->type) {
                'fk' => fn () => app(ModuleManager::class)->resource($f->target)->model::factory()->create()->id,
                'enum' => $f->default ?? $this->faker->randomElement($f->options),
                'int' => str_contains($n, 'tahun') ? 2026 : ($f->default ?? $this->faker->numberBetween(1, 50)),
                'dec', 'dec4', 'qty' => $f->default ?? $this->faker->randomFloat(2, 1, 60),
                'money' => $f->default ?? $this->faker->numberBetween(1, 100) * 1000,
                // Tanggal dibuat menaik menurut urutan kolom supaya tanggal selesai tidak mendahului tanggal mulai.
                'date' => (str_contains($n, 'kedaluwarsa') ? now()->addDays(60) : now()->subDays($hari -= $this->faker->numberBetween(1, 8)))->toDateString(),
                'datetime' => now()->subHours($this->faker->numberBetween(1, 200)),
                'time' => '08:00', 'bool' => (bool) $f->default,
                'image', 'file', 'video' => 'modul/uji/contoh', 'geo' => '{"type":"Point","coordinates":[98.6,3.5]}', 'json' => [],
                'lat' => 3.5, 'lng' => 98.6,
                default => $n === 'jalur' ? 'uji/contoh' : ($f->unique ? strtoupper($this->faker->unique()->bothify('??######')) : $this->faker->words(2, true)),
            };
            if ($n === 'kode_lacak') {
                unset($out[$n]);
            }
        }

        return $out;
    }
}
