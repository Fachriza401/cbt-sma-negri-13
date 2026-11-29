<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use App\Services\SessionService;
use Illuminate\Http\Request;

class ProctorController extends Controller
{
    public function overview(Request $request)
    {
        $teacher = auth('teacher')->user();
        $classes = $teacher->supervision_classes ?? [];

        $sessions = ExamSession::query()
            ->with(['student', 'exam'])
            ->join('students', 'students.id', '=', 'exam_sessions.student_id')
            ->select('exam_sessions.*')
            ->whereIn('students.class_name', $classes)
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('exam_sessions.status', $status))
            ->when($request->input('exam_id'), fn ($q, $id) => $q->where('exam_sessions.exam_id', $id))
            ->latest('exam_sessions.created_at')
            ->paginate(25)
            ->withQueryString();

        return view('teacher.proctor.overview', [
            'sessions' => $sessions,
            'teacher' => $teacher,
            'filters' => $request->only(['status', 'exam_id']),
        ]);
    }

    public function lock(ExamSession $session, SessionService $service)
    {
        $this->authorizeSession($session);
        $service->lock($session, 'Dikunci manual oleh Pengawas.');

        return back()->with('success', 'Sesi dikunci; timer dijeda.');
    }

    public function unlock(ExamSession $session, SessionService $service)
    {
        $this->authorizeSession($session);
        $service->unlock($session);

        return back()->with('success', 'Sesi dibuka kunci; waktu dilanjutkan.');
    }

    public function forceSubmit(ExamSession $session, SessionService $service)
    {
        $this->authorizeSession($session);
        $service->submit($session);

        return back()->with('success', 'Ujian siswa diselesaikan.');
    }

    protected function authorizeSession(ExamSession $session): void
    {
        $teacher = auth('teacher')->user();
        abort_unless($teacher->canUnlockExam($session->exam, $session->student->class_name), 403, 'Anda tidak berwenang membuka kunci siswa ini.');
    }
}
