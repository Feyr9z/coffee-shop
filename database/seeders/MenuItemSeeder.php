<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create food categories with specific menu items
        $foodCategory = Category::firstOrCreate(
            ['name' => 'Food'],
            [
                'description' => 'Delicious main courses and appetizers',
                'status' => 'active'
            ]
        );

        // Create food items
        $this->createMenuItem($foodCategory, 'Nasi Goreng Special', 25000, 'Special fried rice with chicken, shrimp, and vegetables');
        $this->createMenuItem($foodCategory, 'Mie Goreng', 23000, 'Stir-fried noodles with vegetables and chicken');
        $this->createMenuItem($foodCategory, 'Ayam Bakar', 35000, 'Grilled chicken with special sauce');
        $this->createMenuItem($foodCategory, 'Sate Ayam', 30000, 'Chicken satay with peanut sauce');

        // Create beverage category with items
        $beverageCategory = Category::firstOrCreate(
            ['name' => 'Beverages'],
            [
                'description' => 'Refreshing drinks and beverages',
                'status' => 'active'
            ]
        );

        // Create beverage items
        $this->createMenuItem($beverageCategory, 'Es Teh Manis', 8000, 'Sweet iced tea');
        $this->createMenuItem($beverageCategory, 'Es Jeruk', 10000, 'Fresh orange juice');
        $this->createMenuItem($beverageCategory, 'Kopi Hitam', 12000, 'Black coffee');
        $this->createMenuItem($beverageCategory, 'Lemon Tea', 15000, 'Refreshing lemon tea');

        // Create dessert category with items
        $dessertCategory = Category::firstOrCreate(
            ['name' => 'Desserts'],
            [
                'description' => 'Sweet treats and desserts',
                'status' => 'active'
            ]
        );

        // Create dessert items
        $this->createMenuItem($dessertCategory, 'Es Krim', 15000, 'Vanilla ice cream with chocolate sauce');
        $this->createMenuItem($dessertCategory, 'Pudding', 12000, 'Caramel pudding');
        $this->createMenuItem($dessertCategory, 'Pisang Goreng', 10000, 'Fried banana with cheese');
        $this->createMenuItem($dessertCategory, 'Roti Bakar', 18000, 'Toasted bread with chocolate and cheese');

        // Create some random items for each category using factory
        Category::all()->each(function ($category) {
            MenuItem::factory()
                ->count(3)
                ->create(['category_id' => $category->id]);
        });
    }

    /**
     * Create a menu item with specific details
     */
    private function createMenuItem(Category $category, string $name, int $price, string $description): void
    {
        MenuItem::firstOrCreate(
            ['name' => $name],
            [
                'category_id' => $category->id,
                'description' => $description,
                'price' => $price,
                'status' => 'available',
                'discount_percentage' => rand(0, 100) <= 30 ? rand(5, 20) : 0, // 30% chance for discount
            ]
        );
    }
}
