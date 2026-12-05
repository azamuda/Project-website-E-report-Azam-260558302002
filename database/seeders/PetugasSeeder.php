<?php

namespace Database\Seeders;

use App\Models\Petugas;
use Illuminate\Database\Seeder;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        $officers = [
            [
                'nama' => 'Rizky Pratama',
                'email' => 'rizky@ereport.id',
                'bidang' => 'Infrastruktur',
                'status' => 'Aktif',
                'tugas_aktif' => 1,
            ],
            [
                'nama' => 'Dewi Lestari',
                'email' => 'dewi@ereport.id',
                'bidang' => 'Kebersihan',
                'status' => 'Aktif',
                'tugas_aktif' => 2,
            ],
            [
                'nama' => 'Arif Hidayat',
                'email' => 'arif@ereport.id',
                'bidang' => 'Fasilitas Publik',
                'status' => 'Nonaktif',
                'tugas_aktif' => 0,
            ],
        ];

        foreach ($officers as $officer) {
            Petugas::query()->firstOrCreate(
                ['email' => $officer['email']],
                $officer
            );
        }
    }
}
