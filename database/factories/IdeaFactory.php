<?php

namespace Database\Factories;

use App\Models\Idea;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Idea>
 */
class IdeaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $title = rtrim($title, '.');

        return [
            'user_id' => null,
            'title' => $title,
            'slug' => Str::slug($title),
            'topic' => fake()->randomElement(['Fotografi', 'Kemasan', 'Bisnis', 'Pemasaran', 'Kriya', 'Cerita']),
            'excerpt' => fake()->sentence(18),
            'content' => fake()->paragraphs(5, true),
            'cover' => fake()->randomElement(Idea::COVER_PRESETS),
            'author_name' => fake()->name(),
            'author_role' => fake()->randomElement(['Pemilik UMKM', 'Konsultan UMKM', 'Penulis lepas']),
            'read_minutes' => fake()->numberBetween(3, 12),
            'likes' => fake()->numberBetween(0, 500),
            'is_featured' => fake()->boolean(20),
            'published_at' => fake()->dateTimeBetween('-6 months', '-1 day'),
        ];
    }

    /**
     * Indicate that the idea is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published_at' => null,
        ]);
    }
}
