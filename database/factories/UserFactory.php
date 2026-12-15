<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Default: akun warga. Password: "password".
     */
    public function definition(): array
    {
        return [
            'username'       => fake()->unique()->userName(),
            'nik'            => fake()->unique()->numerify('3319############'),
            'password'       => static::$password ??= Hash::make('password'),
            'role'           => 'WARGA',
            'remember_token' => Str::random(10),
        ];
    }

    /** Akun petugas (admin). */
    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'ADMIN']);
    }
}
