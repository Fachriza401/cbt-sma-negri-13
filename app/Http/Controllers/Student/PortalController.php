<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Services\ExamStateService;
use App\Services\SessionService;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function dashboard()
    {
        $student = auth('student')->user();

        $exams = Exam::query()
            ->where('status', 'active')
            ->where(function ($q) use ($student) {
                $q->whereNull('target_classes');
                foreach ([$student->class_name] as $class) {
                    $q->orWhereJsonContains('target_classes', $class);
                }
            })
            ->orderBy('schedule_order')
            ->get();

        return view('student.dashboard', [
            'student' => $student,
            'exams' => $exams,
            'sessions' => $student->sessions()->with('exam')->latest()->get(),
        ]);
    }

    public function joinForm(Request $request)
    {
        $token = $request->string('token')->toString();

        return view('student.join', [
            'token' => $token,
            'exam' => $token ? Exam::query()->where('token', $token)->first() : null,
        ]);
    }

    public function join(Request $request, SessionService $service)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'device_id' => ['nullable', 'string', 'max:100'],
            'platform' => ['nullable', 'string', 'max:50'],
        ]);

        $student = auth('student')->user();
        $exam = Exam::query()->where('token', strtoupper($data['token']))->firstOrFail();

        $session = $service->join($student, $exam, [
            'device_id' => $data['device_id'] ?? $request->cookie('cbt_device_id'),
            'platform' => $data['platform'] ?? $this->platformOf($request->userAgent()),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('student.room', $session)
            ->with('success', 'Sesi ujian siap. Jawaban tersimpan otomatis di server.');
    }

    public function room(ExamSession $session, ExamStateService $state)
    {
        abort_unless($session->student_id === auth('student')->id(), 403);

        return view('student.room', [
            'state' => $state->build($session),
        ]);
    }

    public function finish(ExamSession $session)
    {
        abort_unless($session->student_id === auth('student')->id(), 403);

        return view('student.finish', ['session' => $session->load('exam')]);
    }

    protected function platformOf(?string $userAgent): string
    {
        $ua = strtolower($userAgent ?? '');

        return match (true) {
            str_contains($ua, 'android') => 'Android',
            str_contains($ua, 'iphone'), str_contains($ua, 'ipad') => 'iOS',
            default => 'Desktop',
        };
    }
}
