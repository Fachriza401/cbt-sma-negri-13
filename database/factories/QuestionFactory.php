<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject_topic' => fake()->randomElement(['Aljabar', 'Geometri', 'Statistika', 'Logika']),
            'prompt' => fake()->sentence(12).'?',
            'options' => [
                'A' => fake()->word(),
                'B' => fake()->word(),
                'C' => fake()->word(),
                'D' => fake()->word(),
            ],
            'correct_option_id' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'weight' => fake()->numberBetween(1, 3),
            'explanation' => fake()->sentence(),
            'order_index' => fake()->numberBetween(1, 100),
        ];
    }
}
