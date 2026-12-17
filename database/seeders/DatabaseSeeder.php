<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Demo (Admin & Warga)
        User::firstOrCreate(
            ['email' => 'admin@civiccare.test'],
            [
                'name' => 'Admin CivicCare',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'warga@civiccare.test'],
            [
                'name' => 'Warga Demo',
                'password' => Hash::make('password123'),
                'role' => 'warga',
            ]
        );

        // Kategori Laporan (4 kategori lama + Lainnya)
        $categories = [
            'Jalan Berlubang',
            'Lampu Jalan Mati',
            'Trotoar Rusak',
            'Saluran Air Tersumbat',
            'Lainnya',
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }
    }
}