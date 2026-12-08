<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kopi Hitam',
                'category' => 'Minuman',
                'description' => 'Kopi hitam',
                'price' => 5000,
                'cold_price' => 7000,
                'emoji' => '☕',
                'image_path' => 'products/r6kogUBKWnU4XfiO2lnJRDb6ja9zkCueIdDvK2f5.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Kopi Susu',
                'category' => 'Minuman',
                'description' => 'Kopi susu',
                'price' => 5000,
                'cold_price' => 7000,
                'emoji' => '🧋',
                'image_path' => 'products/ntO0vwUl4XqwnoIq9yRIGFkdMoal71HU917M0gNg.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Teh Manis',
                'category' => 'Minuman',
                'description' => 'Teh segar dan manis',
                'price' => 4000,
                'cold_price' => 5000,
                'emoji' => '🥤',
                'image_path' => 'products/Ka3SdxDWsKjCReMpGg3UICdKVT0D0b9XkXMR6UgR.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Mie Goreng',
                'category' => 'Makanan',
                'description' => 'Mie hangat favorit',
                'price' => 10000,
                'cold_price' => null,
                'emoji' => '🍜',
                'image_path' => 'products/81dZF4PNfFx8E8AT4VVyrc7LiE0MEG36lciS5YQf.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Teh Tarik',
                'category' => 'Minuman',
                'description' => 'es teh tarik',
                'price' => 6000,
                'cold_price' => 7000,
                'emoji' => '☕',
                'image_path' => 'products/hJ7HM4QBfHVSTzs6kf1RJLiFL2ycEwHm4mlW6qB1.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Mie Rebus',
                'category' => 'Makanan',
                'description' => null,
                'price' => 10000,
                'cold_price' => null,
                'emoji' => '☕',
                'image_path' => 'products/T086oLSZjJz0AJvXghmmWm98ztztL5uMmPgV24Ye.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Nasi Goreng',
                'category' => 'Makanan',
                'description' => 'nasi goreng',
                'price' => 10000,
                'cold_price' => null,
                'emoji' => '☕',
                'image_path' => 'products/3soci8x6ZB4mGfFXzt2ullZjjcsxlAopehTjNQ65.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Cappucino',
                'category' => 'Minuman',
                'description' => null,
                'price' => 6000,
                'cold_price' => 7000,
                'emoji' => '☕',
                'image_path' => 'products/kmrNSqtdcqECqmFvmLxJPC8wuFNKdb85OhPT9jfV.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Extrajosh Susu',
                'category' => 'Minuman',
                'description' => null,
                'price' => 6000,
                'cold_price' => 7000,
                'emoji' => '☕',
                'image_path' => 'products/CQIVJHy62HfUvNRnaWuMsbUj6coOC0Zp3QL3MFo3.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Teh Talua',
                'category' => 'Minuman',
                'description' => null,
                'price' => 10000,
                'cold_price' => 10000,
                'emoji' => '☕',
                'image_path' => 'products/yezBz4X6MbCmzFJdjZicJQF4JKkb1QV9D7hcnSe8.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Kukubima Susu',
                'category' => 'Minuman',
                'description' => null,
                'price' => 7000,
                'cold_price' => 7000,
                'emoji' => '☕',
                'image_path' => 'products/PsYWTnSXttmPclWNR9JWrxdfXpFWdn3SP7GosgsQ.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
