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
        // Create main categories
        $mainCategories = [
            [
                'name' => 'Food',
                'description' => 'Delicious main courses and appetizers',
                'status' => 'active'
            ],
            [
                'name' => 'Beverages',
                'description' => 'Refreshing drinks and beverages',
                'status' => 'active'
            ],
            [
                'name' => 'Desserts',
                'description' => 'Sweet treats and desserts',
                'status' => 'active'
            ],
            [
                'name' => 'Snacks',
                'description' => 'Light bites and appetizers',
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

        // Create additional random categories using factory
        Category::factory()
            ->count(3)
            ->active() // Make sure they're active
            ->create();
    }
}
