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
        Product::create(['name' => 'Beras 5 Kg', 'description' => 'Beras premium', 'price' => 65000, 'stock' => 50]);
        Product::create(['name' => 'Minyak Goreng 2 L', 'description' => 'Minyak sawit', 'price' => 38000, 'stock' => 40]);
        Product::create(['name' => 'Gula Pasir 1 Kg', 'description' => 'Gula putih', 'price' => 17000, 'stock' => 60]);

        // Karyawan contoh
        Employee::create(['nama' => 'Budi Santoso', 'alamat' => 'Surabaya', 'telp' => '081234567890', 'jabatan' => 'Kasir']);
        Employee::create(['nama' => 'Siti Aminah', 'alamat' => 'Sidoarjo', 'telp' => '081298765432', 'jabatan' => 'Gudang']);
    }
}
