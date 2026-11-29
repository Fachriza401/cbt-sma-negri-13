<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nip' => fake()->unique()->numerify('#########'),
            'username' => fake()->unique()->userName(),
            'password' => 'password',
            'name' => fake()->name(),
            'assigned_subject' => 'Mapel Test',
            'supervision_classes' => ['X Test'],
            'supervision_subjects' => ['Semua Mapel'],
            'allow_cross_subject_unlock' => false,
            'is_active' => true,
        ];
    }
}
