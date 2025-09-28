<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->text('100'),
            'slug' => Str::slug(fake()->text('100')),
            'body' => fake()->text('300'),
            'image' => 'logo.jpg',
            'user_id' => random_int(1, 2),
            'category_id' => random_int(1, 5),
        ];
    }
}
