<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'body' => fake()->text(),
            'is_approved' => fake()->boolean(),
            'article_id' => Article::factory(),
            'user_id' => User::factory(),
        ];
    }
}
