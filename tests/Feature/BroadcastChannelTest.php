<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BroadcastChannelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('broadcasting.default', 'reverb');
        require base_path('routes/channels.php');
    }

    public function test_student_can_authorize_own_session_channel(): void
    {
        $student = Student::factory()->create();
        $session = $this->sessionFor($student);
        $channel = "private-session.{$session->id}";

        $this->actingAs($student, 'student')->post('/broadcasting/auth', [
            'channel_name' => $channel,
            'socket_id' => '1234.5678',
        ])->assertOk();
    }

    public function test_other_student_cannot_authorize_session_channel(): void
    {
        $student = Student::factory()->create();
        $other = Student::factory()->create();
        $session = $this->sessionFor($student);
        $channel = "private-session.{$session->id}";

        $this->actingAs($other, 'student')->post('/broadcasting/auth', [
            'channel_name' => $channel,
            'socket_id' => '8765.4321',
        ])->assertForbidden();
    }

    private function sessionFor(Student $student): ExamSession
    {
        $exam = Exam::factory()->create([
            'status' => 'active',
            'target_classes' => [$student->class_name],
        ]);

        return ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'status' => 'active',
            'expires_at' => now()->addMinutes(30),
        ]);
    }
}
