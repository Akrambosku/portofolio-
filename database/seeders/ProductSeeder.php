<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kaos Paramadina',
                'price' => 125000,
                'stock' => 40,
                'description' => 'Kaos katun combed 30s edisi resmi Universitas Paramadina.',
            ],
            [
                'name' => 'Tumbler Paramadina',
                'price' => 95000,
                'stock' => 25,
                'description' => 'Tumbler stainless 500 ml tahan panas dan dingin.',
            ],
            [
                'name' => 'Tote Bag Kanvas',
                'price' => 65000,
                'stock' => 50,
                'description' => 'Tote bag kanvas tebal untuk kebutuhan kuliah sehari-hari.',
            ],
            [
                'name' => 'Lanyard & ID Card Holder',
                'price' => 35000,
                'stock' => 80,
                'description' => 'Lanyard printing dua sisi lengkap dengan card holder.',
            ],
            [
                'name' => 'Jaket Hoodie Paramadina',
                'price' => 225000,
                'stock' => 15,
                'description' => 'Hoodie fleece premium nyaman dipakai di ruang ber-AC.',
            ],
        ];

        foreach ($products as $product) {
            Product::query()->firstOrCreate(
                ['name' => $product['name']],
                $product,
            );
        }
    }
}
