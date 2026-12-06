<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->numberBetween(25, 450) * 1000;

        return [
            'seller_id' => Seller::factory(),
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'price' => $price,
            'compare_price' => fake()->boolean(30) ? $price + fake()->numberBetween(10, 60) * 1000 : null,
            'unit' => fake()->randomElement(['pcs', 'pack', 'botol', 'set']),
            'description' => fake()->paragraphs(3, true),
            'image' => fake()->randomElement([
                '/images/product-batik-tote.jpg',
                '/images/product-coffee.jpg',
                '/images/product-pottery.jpg',
                '/images/product-rattan-bag.jpg',
                '/images/product-candle.jpg',
                '/images/product-basket.jpg',
            ]),
            'rating' => fake()->randomFloat(1, 3.8, 5),
            'reviews_count' => fake()->numberBetween(5, 220),
            'sold_count' => fake()->numberBetween(10, 1500),
            'stock' => fake()->numberBetween(5, 120),
            'is_featured' => fake()->boolean(40),
            'badge' => fake()->randomElement([null, 'Terlaris', 'Favorit', 'Handmade']),
        ];
    }

    /**
     * Indicate that the product is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }
}
