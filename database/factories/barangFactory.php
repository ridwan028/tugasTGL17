<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\barang>
 */
class barangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_barang' => 'barang'.fake()->unique()->randomElement(['A', 'B', 'C', 'D', 'E']),
            'asal_barang' => fake()->address(),
            'jumlah_barang' => fake()->numberBetween(1, 100),
            'kategori' => fake()->randomElement(['elektronik', 'perkakas', 'alat tulis', 'lainnya']),
        ];
    }
}
