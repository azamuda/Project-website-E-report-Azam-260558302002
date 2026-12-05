<?php

namespace Database\Factories;

use App\Models\Laporan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PetugasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'bidang' => fake()->randomElement(Laporan::CATEGORIES),
            'status' => 'Aktif',
            'tugas_aktif' => 0,
        ];
    }
}
