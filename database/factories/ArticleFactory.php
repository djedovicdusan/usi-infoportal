<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'lead' => fake()->text(),
            'body' => fake()->text(),
            'source_url' => fake()->word(),
            'status' => fake()->randomElement(['draft', 'in_review', 'published', 'archived']),
            'published_at' => fake()->dateTime(),
            'views' => fake()->randomNumber(),
            'category_id' => Category::factory(),
            'author_id' => User::factory(),
            'editor_id' => User::factory(),
        ];
    }
}
