<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'nama_produk' => $this->faker->unique()->word . ' ' . $this->faker->randomNumber(3),
            'kategori' => $this->faker->randomElement(['Alat Tulis','Elektronik','Bahan']),
            'satuan' => 'pcs',
            'stok' => $this->faker->numberBetween(0,200),
            'harga' => $this->faker->numberBetween(1000,500000),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
