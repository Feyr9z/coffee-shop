<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    public function definition(): array
    {
        $price = $this->faker->numberBetween(10000, 100000);
        $hasDiscount = $this->faker->boolean(30); // 30% chance to have discount

        return [
            'name' => $this->faker->unique()->words(rand(2, 4), true),
            'description' => $this->faker->optional(80)->paragraph(), // 80% chance to have description
            'price' => $price,
            'discount_percentage' => $hasDiscount ? $this->faker->numberBetween(5, 30) : 0,
            'status' => $this->faker->randomElement(['available', 'unavailable']),
            'category_id' => Category::factory(),
            'photo_url' => null, // We'll handle this in the seeder
        ];
    }

    /**
     * Indicate that the menu item is available.
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    /**
     * Indicate that the menu item has a discount.
     */
    public function withDiscount(): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_percentage' => $this->faker->numberBetween(5, 30),
        ]);
    }
}
