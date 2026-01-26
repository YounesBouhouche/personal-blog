<?php

namespace Database\Factories;

use App\Models\User;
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
        $title = $this->faker->sentence();
        return [
            'title' => $title,
            'slug' => str($title)->slug(),
            'excerpt' => $this->faker->paragraph(),
            'content' => $this->faker->markdown(),
            'image' => $this->faker->newImageUrl(),
            'status' => $this->faker->randomElement(['draft', 'published', 'published', 'published', 'published', 'archived']),
            'published_at' => $this->faker->optional()->dateTimeBetween('-1 year', '+2 day'),
            'category_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}
