<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_bootstrap_endpoint_are_available(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SMAN 13 Medan')
            ->assertSee('SMA NEGERI 13 MEDAN')
            ->assertSee('kemendikdasmen-wordmark.png')
            ->assertSee(route('student.login'), false)
            ->assertSee('Portal untuk siswa, guru, dan admin')
            ->assertDontSee('Pilih jenis akun');

        $this->get(route('student.login'))
            ->assertOk()
            ->assertSee('Masuk ke Portal CBT')
            ->assertDontSee('Kembali ke Beranda')
            ->assertDontSee('kemendikdasmen-wordmark.png');
        $this->get(route('teacher.login'))->assertRedirect(route('student.login'));
        $this->get(route('admin.login'))
            ->assertRedirect(route('student.login'));

        $this->getJson(route('api.public.bootstrap'))
            ->assertOk()
            ->assertJsonPath('school_name', 'SMA Negeri 13 Medan')
            ->assertJsonPath('portal_locked', false);
    }

    public function test_student_can_login_join_answer_and_submit_via_api(): void
    {
        $exam = Exam::factory()->create([
            'token' => 'MATH2026',
            'status' => 'active',
            'target_classes' => ['X Merdeka 1'],
            'duration_minutes' => 30,
        ]);
        $question = Question::factory()->for($exam)->create(['correct_option_id' => 'A']);
        Student::factory()->create([
            'username' => 'siswa001',
            'password' => 'siswa123',
            'class_name' => 'X Merdeka 1',
        ]);

        $this->postJson('/api/student/login', [
            'identity' => 'siswa001',
            'password' => 'siswa123',
        ])->assertOk()->assertJsonPath('student.class_name', 'X Merdeka 1');

        $state = $this->postJson('/api/student/join', [
            'token' => 'MATH2026',
            'device_id' => 'device-test',
        ])->assertOk()->json('state');

        $this->assertSame(1, $state['session_epoch']);
        $this->assertCount(1, $state['questions']);

        $this->postJson('/api/student/answer', [
            'session_id' => $state['session_id'],
            'session_epoch' => $state['session_epoch'],
            'question_id' => $question->id,
            'selected_option_id' => 'A',
        ])->assertOk()->assertJsonPath('ok', true);

        $this->postJson('/api/student/heartbeat', [
            'session_id' => $state['session_id'],
            'session_epoch' => $state['session_epoch'],
        ])->assertOk()->assertJsonPath('ok', true);

        $this->postJson('/api/student/submit', [
            'session_id' => $state['session_id'],
            'session_epoch' => $state['session_epoch'],
            'pending_count' => 1,
        ])->assertStatus(409);

        $this->postJson('/api/student/submit', [
            'session_id' => $state['session_id'],
            'session_epoch' => $state['session_epoch'],
            'pending_count' => 0,
        ])->assertOk()
            ->assertJsonPath('status', 'submitted')
            ->assertJsonPath('score', 100)
            ->assertJsonPath('correct_count', 1);
    }
}
