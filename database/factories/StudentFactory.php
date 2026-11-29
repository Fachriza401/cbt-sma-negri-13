<?php

namespace Database\Factories;

use App\Support\SchoolConfig;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $className = 'X Test';

        return [
            'nisn' => fake()->unique()->numerify('##########'),
            'username' => 'siswa'.fake()->unique()->numerify('####'),
            'password' => 'siswa123',
            'name' => fake()->name(),
            'class_name' => $className,
            'grade_band' => 'X',
            'exam_card_number' => 'SMAN13-'.strtoupper(Str::random(8)),
            'room_name' => fake()->randomElement(SchoolConfig::ROOMS),
            'seat_number' => str_pad((string) fake()->numberBetween(1, 36), 2, '0', STR_PAD_LEFT),
            'is_active' => true,
        ];
    }
}
