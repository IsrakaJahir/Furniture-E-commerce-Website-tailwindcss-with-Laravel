<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucwords($this->faker->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'category' => $this->faker->randomElement(['chairs', 'tables', 'sofas', 'beds', 'desks']),
            'description' => $this->faker->sentence(14),
            'price' => $this->faker->randomFloat(2, 50, 600),
            'sale_price' => null,
            'image' => 'img/chair.jpg',
            'is_featured' => false,
        ];
    }

    public function onSale(): static
    {
        return $this->state(fn (array $attributes) => ['sale_price' => round($attributes['price'] * 0.8, 2)]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
