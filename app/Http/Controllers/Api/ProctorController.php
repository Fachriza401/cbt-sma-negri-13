<?php

namespace App\Http\Controllers\Api;

use App\Exports\RecapExport;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Teacher;
use App\Services\QuestionImportService;
use App\Services\RecapService;
use App\Services\SessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class ProctorController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $teacher = Teacher::query()
            ->where('username', $data['identity'])
            ->orWhere('nip', $data['identity'])
            ->first();

        if (! $teacher || ! $teacher->is_active || ! Hash::check($data['password'], $teacher->password)) {
            return response()->json(['message' => 'Kredensial tidak valid.'], 422);
        }

        Auth::guard('teacher')->login($teacher);
        $request->session()->regenerate();

        return response()->json(['teacher' => [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'assigned_subject' => $teacher->assigned_subject,
        ]]);
    }

    public function overview()
    {
        $teacher = auth('teacher')->user();
        $classes = $teacher->supervision_classes ?? [];

        return response()->json([
            'exams' => Exam::query()->where('teacher_id', $teacher->id)->get(),
            'sessions' => ExamSession::query()->with(['student', 'exam'])
                ->join('students', 'students.id', '=', 'exam_sessions.student_id')
                ->select('exam_sessions.*')
                ->whereIn('students.class_name', $classes)
                ->latest('exam_sessions.created_at')->take(100)->get(),
        ]);
    }

    public function exams(Request $request)
    {
        return response()->json(['exams' => Exam::query()->where('teacher_id', auth('teacher')->id())->get()]);
    }

    public function parseQuestions(Request $request, QuestionImportService $service)
    {
        $data = $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv,docx', 'max:5120']]);

        return response()->json($service->parse($request->file('file')));
    }

    public function lock(ExamSession $session, SessionService $service)
    {
        $this->authorize($session);
        $service->lock($session, 'Dikunci manual oleh Pengawas (API).');

        return response()->json(['ok' => true, 'status' => 'locked']);
    }

    public function unlock(ExamSession $session, SessionService $service)
    {
        $this->authorize($session);
        $service->unlock($session);

        return response()->json(['ok' => true, 'status' => 'active']);
    }

    public function forceSubmit(ExamSession $session, SessionService $service)
    {
        $this->authorize($session);
        $session = $service->submit($session);

        return response()->json(['ok' => true, 'score' => $session->score]);
    }

    public function recapExport(Request $request, RecapService $service)
    {
        $teacher = auth('teacher')->user();
        $classes = $teacher->supervision_classes ?? [];
        if ($teacher->homeroom_class) {
            $classes = array_values(array_unique([...$classes, $teacher->homeroom_class]));
        }
        $query = $service->query($request->only(['grade', 'class', 'exam_id', 'search']))
            ->whereIn('students.class_name', $classes);

        return Excel::download(new RecapExport($query, $service), 'rekap-guru-'.now()->format('Ymd-His').'.xlsx');
    }

    protected function authorize(ExamSession $session): void
    {
        $teacher = auth('teacher')->user();
        abort_unless($teacher->canUnlockExam($session->exam, $session->student->class_name), 403);
    }
}
