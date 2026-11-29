<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\Student;
use App\Services\ExamStateService;
use App\Services\SessionService;
use App\Support\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class StudentController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Setting::get('portal_locked', false)) {
            return response()->json(['message' => Setting::get('portal_lock_message')], 423);
        }

        $student = Student::query()
            ->where('username', $data['identity'])
            ->orWhere('nisn', $data['identity'])
            ->first();

        if (! $student || ! $student->is_active || ! Hash::check($data['password'], $student->password)) {
            return response()->json(['message' => 'Kredensial tidak valid.'], 422);
        }

        Auth::guard('student')->login($student);
        $request->session()->regenerate();

        return response()->json([
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'nisn' => $student->nisn,
                'class_name' => $student->class_name,
                'room_name' => $student->room_name,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();

        return response()->json(['ok' => true]);
    }

    public function join(Request $request, SessionService $service, ExamStateService $state): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'device_id' => ['nullable', 'string', 'max:100'],
            'platform' => ['nullable', 'string', 'max:50'],
        ]);

        $exam = Exam::query()->where('token', strtoupper($data['token']))->firstOrFail();
        $session = $service->join(auth('student')->user(), $exam, [
            'device_id' => $data['device_id'] ?? null,
            'platform' => $data['platform'] ?? null,
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['state' => $state->build($session)]);
    }

    public function answer(Request $request, SessionService $service): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'uuid'],
            'session_epoch' => ['required', 'numeric'],
            'question_id' => ['required', 'integer'],
            'selected_option_id' => ['required', 'string'],
        ]);

        $session = $this->session($data['session_id']);
        $service->assertEpoch($session, $data['session_epoch']);
        $service->assertUsable($session);

        $question = Question::query()->where('id', $data['question_id'])->where('exam_id', $session->exam_id)->firstOrFail();
        abort_unless(array_key_exists($data['selected_option_id'], $question->options ?? []), 422, 'Opsi tidak valid.');

        $session->answers()->updateOrCreate(
            ['question_id' => $question->id],
            ['selected_option_id' => $data['selected_option_id'], 'answered_at' => now()],
        );

        return response()->json([
            'ok' => true,
            'session_epoch' => $session->session_epoch,
            'question_id' => $question->id,
        ]);
    }

    public function flag(Request $request, SessionService $service): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'uuid'],
            'session_epoch' => ['required', 'numeric'],
            'question_id' => ['required', 'integer'],
        ]);

        $session = $this->session($data['session_id']);
        $service->assertEpoch($session, $data['session_epoch']);
        $service->assertUsable($session);

        $flags = array_map('intval', $session->flagged_question_ids ?? []);
        $id = (int) $data['question_id'];
        $flags = in_array($id, $flags, true) ? array_values(array_filter($flags, fn ($v) => $v !== $id)) : [...$flags, $id];
        $session->update(['flagged_question_ids' => $flags]);

        return response()->json(['ok' => true, 'flagged' => $flags]);
    }

    public function progress(Request $request, SessionService $service): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'uuid'],
            'session_epoch' => ['required', 'numeric'],
            'current_index' => ['required', 'integer', 'min:0'],
        ]);

        $session = $this->session($data['session_id']);
        $service->assertEpoch($session, $data['session_epoch']);

        $session->update([
            'current_question_index' => $data['current_index'],
            'is_connected' => true,
            'last_heartbeat_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'uuid'],
            'session_epoch' => ['required', 'numeric'],
        ]);

        $session = $this->session($data['session_id']);
        app(SessionService::class)->assertEpoch($session, $data['session_epoch']);
        $session->update(['is_connected' => true, 'last_heartbeat_at' => now()]);

        return response()->json(['ok' => true, 'server_time' => now()->toIso8601String()]);
    }

    public function violation(Request $request, SessionService $service): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'uuid'],
            'session_epoch' => ['required', 'numeric'],
            'type' => ['required', 'string', 'max:80'],
            'detail' => ['nullable', 'string', 'max:500'],
            'platform' => ['nullable', 'string', 'max:50'],
        ]);

        $session = $this->session($data['session_id']);
        $service->assertEpoch($session, $data['session_epoch']);

        if (! $session->isSubmitted()) {
            $violation = $service->recordViolation($session, $data['type'], $data['detail'] ?? null, $data['platform'] ?? null);
        }

        $session->refresh();

        return response()->json([
            'ok' => true,
            'violation_count' => $session->violations()->count(),
            'status' => $session->status->value,
            'status_label' => $session->status->label(),
            'max_violations' => $session->exam->max_violations,
            'locked_at' => $session->locked_at?->toIso8601String(),
            'expires_at' => $session->expires_at?->toIso8601String(),
        ]);
    }

    public function submit(Request $request, SessionService $service): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'uuid'],
            'session_epoch' => ['required', 'numeric'],
            'pending_count' => ['required', 'integer', 'min:0'],
        ]);

        $session = $this->session($data['session_id']);
        $service->assertEpoch($session, $data['session_epoch']);

        if ($data['pending_count'] > 0) {
            throw new ConflictHttpException('Masih ada jawaban yang belum terkirim. Silakan coba kirim ulang sebelum mengumpulkan.');
        }

        $session = $service->submit($session);

        return response()->json([
            'ok' => true,
            'status' => $session->status->value,
            'score' => $session->score,
            'correct_count' => $session->correct_count,
            'total_questions' => $session->total_questions,
        ]);
    }

    public function state(string $id, ExamStateService $state): JsonResponse
    {
        $session = $this->session($id);

        return response()->json(['state' => $state->build($session)]);
    }

    protected function session(string $id): ExamSession
    {
        $session = ExamSession::query()->with('exam')->findOrFail($id);
        abort_unless($session->student_id === auth('student')->id(), 403);

        return $session;
    }
}
