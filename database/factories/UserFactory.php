<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $kelurahan = fake()->randomElement(['Sukamaju', 'Sukaraja', 'Cempaka']);
        $rtRw = sprintf('RT %02d / RW %02d', fake()->numberBetween(1, 8), fake()->numberBetween(1, 5));

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'nik' => fake()->unique()->numerify('3201############'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('Password123!'),
            'no_whatsapp' => '081234567890',
            'kelurahan' => $kelurahan,
            'rt_rw' => $rtRw,
            'alamat' => "{$rtRw} Kelurahan {$kelurahan}",
            'role' => 'warga',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
            'nik' => null,
            'kelurahan' => 'Sukamaju',
            'rt_rw' => 'Kantor Wilayah',
            'alamat' => 'Kantor Pelayanan E-Report Terpadu',
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
