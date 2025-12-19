<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@simpro.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $mahasiswaData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@student.unsoed.ac.id',
                'institution' => 'Universitas Jenderal Soedirman',
                'phone_number' => '081234567890',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@student.uny.ac.id',
                'institution' => 'Universitas Negeri Yogyakarta',
                'phone_number' => '081234567891',
            ],
            [
                'name' => 'Ahmad Wijaya',
                'email' => 'ahmad@student.ugm.ac.id',
                'institution' => 'Universitas Gadjah Mada',
                'phone_number' => '081234567892',
            ],
        ];

        foreach ($mahasiswaData as $data) {
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'institution' => $data['institution'],
                'phone_number' => $data['phone_number'],
                'email_verified_at' => now(),
            ]);
        }
    }
}
