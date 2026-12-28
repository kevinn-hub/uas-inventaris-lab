<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Barang>
 */
class BarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => fake()->numberBetween(1, 3),
            'kode_barang' => fake()->unique()->numerify('BRG-#####'),
            'nama_barang' => fake()->words(2, true),
            'tahun_pengadaan' => fake()->numberBetween(2000, 2025),
            'jumlah' => fake()->numberBetween(0, 50),
            'lokasi' => fake()->sentence(3),
        ];
    }
}
