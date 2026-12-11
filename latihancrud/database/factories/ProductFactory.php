<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                    'Beras', 'Minyak Goreng', 'Gula Pasir', 'Tepung Terigu', 'Kopi Bubuk',
                    'Teh Celup', 'Susu UHT', 'Mie Instan', 'Sabun Mandi', 'Deterjen',
                    'Garam', 'Kecap Manis', 'Sarden Kaleng', 'Biskuit', 'Sirup',
                ]) . ' ' .
                fake()->randomElement(['Sari', 'Murni', 'Prima', 'Nusantara', 'Bintang']) . ' ' .
                fake()->randomElement(['250 g', '500 g', '1 Kg', '2 Kg', '5 Kg']),
            'description' => fake()->sentence(6),
            'price'       => fake()->numberBetween(5, 200) * 1000,
            'stock'       => fake()->numberBetween(10, 200),
        ];
    }
}
