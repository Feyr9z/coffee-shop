<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Hot Coffee',
                'description' => 'Warm coffee beverages',
                'status' => 'active'
            ],
            [
                'name' => 'Cold Coffee',
                'description' => 'Chilled coffee beverages',
                'status' => 'active'
            ],
            [
                'name' => 'Main Course',
                'description' => 'Primary dishes',
                'status' => 'active'
            ],
            [
                'name' => 'Appetizers',
                'description' => 'Starter dishes',
                'status' => 'active'
            ],
            [
                'name' => 'Desserts',
                'description' => 'Sweet treats and desserts',
                'status' => 'active'
            ],
            [
                'name' => 'Beverages',
                'description' => 'Various drinks',
                'status' => 'active'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
