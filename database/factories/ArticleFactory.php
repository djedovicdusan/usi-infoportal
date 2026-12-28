<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    /**
     * Define the model's default state: nacrt, bez urednika i datuma objave.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'lead' => fake()->text(),
            'body' => fake()->text(),
            'source_url' => fake()->url(),
            'status' => 'draft',
            'published_at' => null,
            'views' => 0,
            'category_id' => Category::factory(),
            'author_id' => User::factory()->state(['role' => 'journalist']),
            'editor_id' => null,
        ];
    }

    // Objavljen clanak ima urednika i datum objave: Article::factory()->published()->create()
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
            'editor_id' => User::factory()->state(['role' => 'editor']),
        ]);
    }
}
