<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ExamStatus;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\ScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $exams = Exam::query()
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->when($request->string('search')->toString(), fn ($q, $term) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhere('token', 'like', "%{$term}%"))
            ->orderBy('scheduled_date')
            ->orderBy('schedule_order')
            ->paginate(20)
            ->withQueryString();

        return view('admin.exams.index', [
            'exams' => $exams,
            'teachers' => Teacher::where('is_active', true)->orderBy('name')->get(),
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'subjects' => Subject::orderBy('name')->pluck('name'),
            'grades' => SchoolClass::query()->whereNotNull('grade_level')->distinct()->orderBy('grade_level')->pluck('grade_level'),
        ]);
    }

    public function store(Request $request, ScheduleService $schedule)
    {
        $data = $this->validateExam($request);
        $schedule->assertWeekday($data['scheduled_date'] ?? null);
        $data['token'] = strtoupper($data['token'] ?: Str::random(8));
        $data['target_classes'] = $data['target_classes'] ?? [];
        $data['max_violations'] = 3;
        $data['status'] = ExamStatus::Draft->value;

        Exam::create($data);

        return back()->with('success', "Paket ujian dibuat dengan token {$data['token']}.");
    }

    public function show(Exam $exam)
    {
        return view('admin.exams.show', [
            'exam' => $exam->load(['questions', 'teacher']),
            'sessions' => $exam->sessions()->with('student')->latest()->take(30)->get(),
            'subjects' => Subject::orderBy('name')->pluck('name'),
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'grades' => SchoolClass::query()->whereNotNull('grade_level')->distinct()->orderBy('grade_level')->pluck('grade_level'),
        ]);
    }

    public function update(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'exists:subjects,name'],
            'grade_level' => ['nullable', Rule::in(SchoolClass::query()->whereNotNull('grade_level')->distinct()->pluck('grade_level')->all())],
            'target_classes' => ['nullable', 'array'],
            'target_classes.*' => ['exists:school_classes,name'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'max_violations' => ['required', 'integer', 'min:1', 'max:50'],
            'proctor_name' => ['nullable', 'string', 'max:150'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'shuffle_questions' => ['boolean'],
            'shuffle_options' => ['boolean'],
            'show_result_immediately' => ['boolean'],
        ]);

        $data['target_classes'] = $data['target_classes'] ?? [];
        $data['max_violations'] = 3;
        $exam->update($data);

        return back()->with('success', 'Paket ujian diperbarui.');
    }

    public function schedule(Request $request, Exam $exam, ScheduleService $schedule)
    {
        $data = $request->validate([
            'scheduled_date' => ['required', 'date'],
            'schedule_order' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $schedule->assertWeekday($data['scheduled_date']);
        $exam->update($data);

        return back()->with('success', 'Jadwal ujian disimpan.');
    }

    public function status(Request $request, Exam $exam)
    {
        $data = $request->validate(['status' => ['required', 'in:draft,active,archived']]);
        $exam->update(['status' => $data['status']]);

        return back()->with('success', 'Status paket ujian diubah menjadi '.$exam->status->label().'.');
    }

    public function destroy(Exam $exam)
    {
        if (! $exam->isDraft()) {
            return back()->with('error', 'Hanya paket berstatus draft yang dapat dihapus.');
        }

        $exam->delete();

        return back()->with('success', 'Paket ujian dihapus.');
    }

    protected function validateExam(Request $request): array
    {
        return $request->validate([
            'token' => ['nullable', 'string', 'max:30', 'unique:exams,token'],
            'title' => ['required', 'string', 'max:150'],
            'subject' => ['required', 'exists:subjects,name'],
            'grade_level' => ['nullable', Rule::in(SchoolClass::query()->whereNotNull('grade_level')->distinct()->pluck('grade_level')->all())],
            'target_classes' => ['nullable', 'array'],
            'target_classes.*' => ['exists:school_classes,name'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'max_violations' => ['required', 'integer', 'min:1', 'max:50'],
            'scheduled_date' => ['nullable', 'date'],
            'schedule_order' => ['nullable', 'integer', 'min:1', 'max:20'],
            'proctor_name' => ['nullable', 'string', 'max:150'],
            'teacher_id' => ['required', 'exists:teachers,id'],
        ]);
    }
}
