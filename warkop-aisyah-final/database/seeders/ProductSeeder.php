<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Kopi Hitam', 'category' => 'Minuman', 'description' => 'Kopi hangat klasik', 'price' => 8000, 'cold_price' => 10000, 'emoji' => '☕'],
            ['name' => 'Es Kopi Susu', 'category' => 'Minuman', 'description' => 'Kopi susu dingin dengan gula aren', 'price' => 12000, 'cold_price' => 14000, 'emoji' => '🧋'],
            ['name' => 'Es Teh Manis', 'category' => 'Minuman', 'description' => 'Teh segar, manis, dan dingin', 'price' => 5000, 'cold_price' => 7000, 'emoji' => '🥤'],
            ['name' => 'Mie Goreng', 'category' => 'Makanan', 'description' => 'Mie hangat favorit', 'price' => 15000, 'emoji' => '🍜'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}