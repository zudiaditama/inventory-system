<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::firstOrCreate([
            'nama_produk' => 'Pensil'
        ],[
            'kategori' => 'Alat Tulis',
            'satuan' => 'pcs',
            'stok' => 100,
            'harga' => 1500,
            'keterangan' => 'Pensil HB'
        ]);
    }
}
