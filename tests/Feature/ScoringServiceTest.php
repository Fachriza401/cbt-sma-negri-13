<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\SessionAnswer;
use App\Models\Student;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoringServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_weighted_score_is_calculated_from_answers(): void
    {
        $exam = Exam::factory()->create();

        $first = Question::factory()->for($exam)->create(['correct_option_id' => 'A', 'weight' => 2]);
        $second = Question::factory()->for($exam)->create(['correct_option_id' => 'B', 'weight' => 1]);
        $third = Question::factory()->for($exam)->create(['correct_option_id' => 'C', 'weight' => 1]);

        $session = ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => Student::factory()->create()->id,
            'status' => 'active',
            'expires_at' => now()->addMinutes(30),
        ]);

        foreach ([[$first, 'A'], [$second, 'D'], [$third, 'C']] as [$question, $option]) {
            SessionAnswer::create([
                'exam_session_id' => $session->id,
                'question_id' => $question->id,
                'selected_option_id' => $option,
            ]);
        }

        $result = app(ScoringService::class)->calculate($session);

        $this->assertSame(75, $result['score']);
        $this->assertSame(2, $result['correct_count']);
        $this->assertSame(3, $result['total_questions']);
    }
}
