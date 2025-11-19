<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\post>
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
            'user_id'=>User::factory(),
            'title'=>fake()->sentence(),
            'slug'=>fake()->slug(3),
            'image' => 'https://picsum.photos/800/600?random=' . rand(1, 9999),
            'body'=>fake()->paragraph(10),
            'published_at'=>fake()->dateTimeBetween('-1 week','+1 week'),
            'featured'=>fake()->boolean(10)
        ];
    }
}
