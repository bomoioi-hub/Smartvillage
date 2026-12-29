<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** @extends Factory<\App\Models\User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    /** Peran, desa, dan wilayah diisi pemanggil lewat forceFill karena tidak boleh diisi massal. */
    public function definition(): array
    {
        return ['name' => fake()->name(), 'username' => fake()->unique()->bothify('uji.????####'), 'email' => fake()->unique()->safeEmail(), 'password' => static::$password ??= Hash::make('password')];
    }
}
