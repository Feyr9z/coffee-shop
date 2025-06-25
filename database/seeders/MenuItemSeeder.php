<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Coffee Category
        $coffeeCategory = Category::firstOrCreate(
            ['name' => 'Coffee'],
            [
                'description' => 'Premium coffee and espresso-based drinks',
                'status' => 'active'
            ]
        );

        $this->createMenuItem($coffeeCategory, 'Espresso', 18000, 'Strong Italian coffee shot');
        $this->createMenuItem($coffeeCategory, 'Americano', 22000, 'Espresso with hot water');
        $this->createMenuItem($coffeeCategory, 'Cappuccino', 28000, 'Espresso with steamed milk and foam');
        $this->createMenuItem($coffeeCategory, 'Latte', 30000, 'Espresso with steamed milk and light foam');
        $this->createMenuItem($coffeeCategory, 'Caramel Macchiato', 35000, 'Vanilla latte with caramel sauce');

        // Non-Coffee Category
        $nonCoffeeCategory = Category::firstOrCreate(
            ['name' => 'Non-Coffee'],
            [
                'description' => 'Tea, juice, and other refreshing beverages',
                'status' => 'active'
            ]
        );

        $this->createMenuItem($nonCoffeeCategory, 'Green Tea Latte', 25000, 'Matcha green tea with steamed milk');
        $this->createMenuItem($nonCoffeeCategory, 'Chai Tea Latte', 28000, 'Spiced tea with steamed milk');
        $this->createMenuItem($nonCoffeeCategory, 'Hot Chocolate', 26000, 'Rich chocolate drink with whipped cream');
        $this->createMenuItem($nonCoffeeCategory, 'Fresh Orange Juice', 20000, 'Freshly squeezed orange juice');
        $this->createMenuItem($nonCoffeeCategory, 'Iced Lemon Tea', 18000, 'Refreshing lemon tea with ice');

        // Pastries Category
        $pastriesCategory = Category::firstOrCreate(
            ['name' => 'Pastries'],
            [
                'description' => 'Fresh baked goods and sweet treats',
                'status' => 'active'
            ]
        );

        $this->createMenuItem($pastriesCategory, 'Croissant', 15000, 'Buttery French pastry');
        $this->createMenuItem($pastriesCategory, 'Blueberry Muffin', 18000, 'Fresh baked muffin with blueberries');
        $this->createMenuItem($pastriesCategory, 'Chocolate Chip Cookie', 12000, 'Homemade chocolate chip cookie');
        $this->createMenuItem($pastriesCategory, 'Cinnamon Roll', 20000, 'Sweet pastry with cinnamon and glaze');
        $this->createMenuItem($pastriesCategory, 'Cheesecake Slice', 32000, 'Rich New York style cheesecake');

        // Light Meals Category
        $lightMealsCategory = Category::firstOrCreate(
            ['name' => 'Light Meals'],
            [
                'description' => 'Sandwiches, salads, and light snacks',
                'status' => 'active'
            ]
        );

        $this->createMenuItem($lightMealsCategory, 'Club Sandwich', 38000, 'Triple-layer sandwich with chicken, bacon, and vegetables');
        $this->createMenuItem($lightMealsCategory, 'Caesar Salad', 35000, 'Fresh romaine lettuce with Caesar dressing');
        $this->createMenuItem($lightMealsCategory, 'Grilled Panini', 32000, 'Pressed sandwich with ham and cheese');
        $this->createMenuItem($lightMealsCategory, 'Avocado Toast', 28000, 'Sourdough bread with smashed avocado');
        $this->createMenuItem($lightMealsCategory, 'Bagel with Cream Cheese', 22000, 'Fresh bagel with cream cheese spread');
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
                'discount_percentage' => rand(0, 100) <= 20 ? rand(5, 15) : 0, // 20% chance for discount
            ]
        );
    }
}
