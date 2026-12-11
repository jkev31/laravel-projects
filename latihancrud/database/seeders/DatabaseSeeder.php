<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{


    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'User Satu',
            'email' => 'user1@gmail.com',
            'password' => 'password',
            'role' => 'user',
        ]);
        User::create([
            'name' => 'User Dua',
            'email' => 'user2@gmail.com',
            'password' => 'password',
            'role' => 'user',
        ]);

        // Produk contoh
        Product::factory(10)->create();
        
        // Karyawan contoh
        Employee::factory(10)->create();
    }
}
