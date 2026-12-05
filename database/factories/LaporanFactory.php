<?php

namespace Database\Factories;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaporanFactory extends Factory
{
    public function definition(): array
    {
        $tanggal = fake()->dateTimeBetween('-150 days', 'now')->format('Y-m-d');

        return [
            'pelapor_id' => User::factory(),
            'judul' => fake()->sentence(5),
            'deskripsi' => fake()->paragraph(),
            'kategori' => fake()->randomElement(Laporan::CATEGORIES),
            'rt_rw' => sprintf('RT %02d / RW %02d', fake()->numberBetween(1, 6), fake()->numberBetween(1, 4)),
            'lokasi' => 'Jl. '.fake()->streetName().' No. '.fake()->numberBetween(1, 99),
            'tanggal' => $tanggal,
            'status' => 'pending',
            'tanggapan' => null,
            'petugas_responder' => null,
        ];
    }

    public function proses(): static
    {
        return $this->state(fn (): array => ['status' => 'proses']);
    }

    public function selesai(): static
    {
        return $this->state(fn (): array => ['status' => 'selesai']);
    }

    public function ditolak(): static
    {
        return $this->state(fn (): array => ['status' => 'ditolak']);
    }
}
