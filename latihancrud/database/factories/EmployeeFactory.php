<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama'    => fake('id_ID')->name(),
            'alamat'  => fake('id_ID')->streetAddress() . ', ' . fake('id_ID')->city(),
            'telp'    => '08' . fake()->numerify('##########'),
            'jabatan' => fake()->randomElement([
                'Kasir', 'Gudang', 'Supervisor', 'Kurir', 'Staf Pembelian', 'Staf Admin',
            ]),
        ];
    }
}
