<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1, // Hot Coffee
                'name' => 'Espresso',
                'description' => 'Strong brewed coffee served in small portions',
                'price' => 3.50,
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Cafe Latte',
                'description' => 'Espresso with steamed milk and a light layer of foam',
                'price' => 4.50,
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Cappuccino',
                'description' => 'Equal parts espresso, steamed milk, and milk foam',
                'price' => 4.50,
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => 2, // Cold Coffee
                'name' => 'Iced Coffee',
                'description' => 'Chilled coffee served over ice',
                'price' => 4.00,
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Iced Latte',
                'description' => 'Espresso and cold milk served over ice',
                'price' => 5.00,
                'stock' => 100,
                'is_available' => true,
            ],
            [
                'category_id' => 3, // Pastries
                'name' => 'Croissant',
                'description' => 'Buttery, flaky pastry',
                'price' => 3.00,
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Chocolate Muffin',
                'description' => 'Rich chocolate muffin',
                'price' => 3.50,
                'stock' => 50,
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => $product['category_id'],
                'name' => $product['name'],
                'slug' => Str::slug($product['name']), // Tambahkan ini
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'is_available' => $product['is_available'],
            ]);
        }
    }
}
