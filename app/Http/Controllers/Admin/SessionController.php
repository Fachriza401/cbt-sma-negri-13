<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SessionStatus;
use App\Events\ExamAnnouncement;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\SessionService;
use App\Support\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $sessions = ExamSession::query()
            ->with(['student', 'exam'])
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->when($request->string('class')->toString(), fn ($q, $class) => $q->whereHas('student', fn ($studentQuery) => $studentQuery->where('class_name', $class)))
            ->when($request->input('exam_id'), fn ($q, $id) => $q->where('exam_id', $id))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.sessions.index', [
            'sessions' => $sessions,
            'exams' => Exam::orderBy('title')->get(),
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
        ]);
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'class_name' => ['required', 'exists:school_classes,name'],
        ]);

        $exam = Exam::findOrFail($data['exam_id']);
        $students = Student::query()->where('class_name', $data['class_name'])->get();
        $created = 0;

        DB::transaction(function () use ($exam, $students, &$created) {
            foreach ($students as $student) {
                if (ExamSession::query()->where('exam_id', $exam->id)->where('student_id', $student->id)->exists()) {
                    continue;
                }

                ExamSession::create([
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'status' => SessionStatus::Active,
                    'question_order' => $exam->questions()->pluck('id')->all(),
                    'total_questions' => $exam->questions()->count(),
                    'started_at' => now(),
                    'expires_at' => now()->addMinutes($exam->duration_minutes),
                ]);
                $created++;
            }
        });

        return back()->with('success', "{$created} sesi dibuat untuk kelas {$data['class_name']}.");
    }

    public function lock(ExamSession $session, SessionService $service)
    {
        $service->lock($session, 'Dikunci manual oleh Admin.');

        return back()->with('success', 'Sesi dikunci. Timer siswa dijeda.');
    }

    public function unlock(ExamSession $session, SessionService $service)
    {
        $service->unlock($session);

        return back()->with('success', 'Sesi dibuka kunci dan waktu dilanjutkan.');
    }

    public function forceSubmit(ExamSession $session, SessionService $service)
    {
        $service->submit($session);

        return back()->with('success', 'Ujian siswa dipaksa selesai dan dinilai.');
    }

    public function broadcast(Request $request)
    {
        $data = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string'],
            'severity' => ['required', 'in:info,warning,danger'],
        ]);

        broadcast(new ExamAnnouncement(
            (int) $data['exam_id'],
            $data['title'],
            $data['message'],
            $data['severity'],
        ));

        Setting::set('latest_broadcast', $data);

        return back()->with('success', 'Pengumuman berhasil disiarkan.');
    }
}
