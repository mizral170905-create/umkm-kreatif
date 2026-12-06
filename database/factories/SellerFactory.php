<?php

namespace Database\Factories;

use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Seller>
 */
class SellerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'city' => fake()->city(),
            'province' => fake()->state(),
            'tagline' => fake()->sentence(4),
            'story' => fake()->paragraphs(2, true),
            'phone' => '08'.fake()->numerify('##########'),
            'instagram' => Str::slug($name, ''),
            'is_verified' => fake()->boolean(70),
            'followers' => fake()->numberBetween(120, 8000),
            'joined_at' => fake()->dateTimeBetween('-4 years')->format('Y-m-d'),
        ];
    }

    /**
     * Indicate that the seller has been verified.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_verified' => true,
        ]);
    }
}
