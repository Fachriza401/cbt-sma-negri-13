<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Question;
use App\Models\SessionViolation;
use App\Models\Student;
use App\Services\SessionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Tests\TestCase;

class SessionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_rejoin_increments_epoch_and_rejects_stale_epoch(): void
    {
        $exam = Exam::factory()->create([
            'status' => 'active',
            'target_classes' => ['X Merdeka 1'],
            'duration_minutes' => 30,
        ]);
        Question::factory()->for($exam)->create();
        $student = Student::factory()->create(['class_name' => 'X Merdeka 1']);

        $service = app(SessionService::class);
        $first = $service->join($student, $exam, ['device_id' => 'device-a']);

        $this->assertSame(1, $first->session_epoch);

        $second = $service->join($student, $exam, ['device_id' => 'device-b']);

        $this->assertSame(2, $second->session_epoch);
        $this->assertSame($first->id, $second->id);

        $this->expectException(ConflictHttpException::class);
        $service->assertEpoch($second->fresh(), 1);
    }

    public function test_lock_pauses_timer_and_unlock_extends_expiry(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-21 10:00:00', 'Asia/Jakarta'));

        $exam = Exam::factory()->create([
            'status' => 'active',
            'target_classes' => ['XI IPA 1'],
            'duration_minutes' => 30,
            'max_violations' => 3,
        ]);
        Question::factory()->for($exam)->create();
        $student = Student::factory()->create(['class_name' => 'XI IPA 1']);

        $service = app(SessionService::class);
        $session = $service->join($student, $exam, ['device_id' => 'device-a']);

        $this->assertSame('2026-11-21 10:30:00', $session->expires_at->format('Y-m-d H:i:s'));

        Carbon::setTestNow(Carbon::parse('2026-11-21 10:05:00', 'Asia/Jakarta'));
        $locked = $service->lock($session, 'Uji coba kunci.');

        $this->assertTrue($locked->isLocked());
        $this->assertSame(1500, $locked->remainingSeconds());

        Carbon::setTestNow(Carbon::parse('2026-11-21 10:10:00', 'Asia/Jakarta'));
        $unlocked = $service->unlock($locked->fresh());

        $this->assertTrue($unlocked->isActive());
        $this->assertSame('2026-11-21 10:35:00', $unlocked->expires_at->format('Y-m-d H:i:s'));
    }

    public function test_violation_limit_locks_session(): void
    {
        $exam = Exam::factory()->create([
            'status' => 'active',
            'target_classes' => ['XII IPA 1'],
            'duration_minutes' => 30,
            'max_violations' => 1,
        ]);
        Question::factory()->for($exam)->create();
        $student = Student::factory()->create(['class_name' => 'XII IPA 1']);

        $service = app(SessionService::class);
        $session = $service->join($student, $exam, ['device_id' => 'device-a']);

        $service->recordViolation($session, 'tab_switch', 'Pindah tab');

        $this->assertTrue($session->fresh()->isLocked());
        $this->assertSame(1, SessionViolation::query()->where('exam_session_id', $session->id)->count());
    }
}
