<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main categories for coffee shop
        $mainCategories = [
            [
                'name' => 'Coffee',
                'description' => 'Premium coffee and espresso-based drinks',
                'status' => 'active'
            ],
            [
                'name' => 'Non-Coffee',
                'description' => 'Tea, juice, and other refreshing beverages',
                'status' => 'active'
            ],
            [
                'name' => 'Pastries',
                'description' => 'Fresh baked goods and sweet treats',
                'status' => 'active'
            ],
            [
                'name' => 'Light Meals',
                'description' => 'Sandwiches, salads, and light snacks',
                'status' => 'active'
            ]
        ];

        // Create main categories
        foreach ($mainCategories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'status' => $category['status']
                ]
            );
        }
    }
}
