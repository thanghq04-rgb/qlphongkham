<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityNewsFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['draft', 'published']);
        
        return [
            'title' => fake()->sentence(),
            'content' => fake()->paragraphs(5, true),
            'image' => null,
            'status' => $status,
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-1 month', 'now') : null,
        ];
    }
}

