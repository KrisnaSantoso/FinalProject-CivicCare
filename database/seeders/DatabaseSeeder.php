<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CivicCare',
            'email' => 'admin@civiccare.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Warga Demo',
            'email' => 'warga@civiccare.test',
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
        ]);

        $categories = ['Jalan Berlubang', 'Lampu Jalan Mati', 'Trotoar Rusak', 'Saluran Air Tersumbat'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}
