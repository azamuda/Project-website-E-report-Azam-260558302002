<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Password123!'),
                'no_whatsapp' => '081100000001',
                'kelurahan' => 'Sukamaju',
                'rt_rw' => 'ADM-001',
                'alamat' => 'Kantor Pelayanan Terpadu E-Report',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'budi@warga.id'],
            [
                'name' => 'Budi Santoso',
                'nik' => '3201982736450001',
                'password' => Hash::make('Password123!'),
                'no_whatsapp' => '0812-3456-7890',
                'kelurahan' => 'Sukamaju',
                'rt_rw' => 'RT 03 / RW 04',
                'alamat' => 'RT 03 / RW 04 Kelurahan Sukamaju',
                'role' => 'warga',
                'email_verified_at' => now(),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'siti@warga.id'],
            [
                'name' => 'Siti Aminah',
                'nik' => '3201982736450002',
                'password' => Hash::make('Password123!'),
                'no_whatsapp' => '0813-5566-7788',
                'kelurahan' => 'Sukaraja',
                'rt_rw' => 'RT 01 / RW 02',
                'alamat' => 'RT 01 / RW 02 Kelurahan Sukaraja',
                'role' => 'warga',
                'email_verified_at' => now(),
            ]
        );

        $existingWarga = User::query()->where('role', 'warga')->count();

        if ($existingWarga < 20) {
            User::factory()->count(20 - $existingWarga)->create();
        }
    }
}
