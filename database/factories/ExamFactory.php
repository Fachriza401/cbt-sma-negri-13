<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ExamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'token' => strtoupper(Str::random(8)),
            'title' => 'Ujian Mapel Test',
            'subject' => 'Mapel Test',
            'grade_level' => null,
            'target_classes' => ['X Test'],
            'duration_minutes' => 90,
            'max_violations' => 3,
            'status' => 'draft',
            'scheduled_date' => null,
            'schedule_order' => 1,
            'proctor_name' => null,
            'shuffle_questions' => false,
            'shuffle_options' => false,
            'show_result_immediately' => true,
        ];
    }
}
