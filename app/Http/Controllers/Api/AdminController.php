<?php

namespace App\Http\Controllers\Api;

use App\Events\ExamAnnouncement;
use App\Exports\TemplateExport;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\QuestionImportService;
use App\Services\ScheduleService;
use App\Services\SessionService;
use App\Services\StudentImportService;
use App\Services\TeacherImportService;
use App\Support\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['username' => ['required', 'string'], 'password' => ['required', 'string']]);
        $admin = Admin::query()->where('username', $data['username'])->first();

        if (! $admin || ! $admin->is_active || ! Hash::check($data['password'], $admin->password)) {
            return response()->json(['message' => 'Kredensial tidak valid.'], 422);
        }

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return response()->json(['admin' => ['id' => $admin->id, 'name' => $admin->name]]);
    }

    public function students()
    {
        return response()->json(['students' => Student::orderBy('class_name')->get()]);
    }

    public function storeStudent(Request $request)
    {
        $data = $request->validate([
            'nisn' => ['required', 'unique:students,nisn'],
            'name' => ['required', 'string'],
            'class_name' => ['required', 'exists:school_classes,name'],
            'username' => ['required', 'unique:students,username'],
            'password' => ['required', 'string', 'min:4'],
            'room_name' => ['nullable', 'string'],
        ]);

        $student = new Student($data);
        $student->grade_band = SchoolClass::where('name', $data['class_name'])->value('grade_level');
        $student->exam_card_number = 'SMAN13-'.strtoupper(Str::random(8));
        $student->setCardPassword($data['password']);
        $student->save();

        return response()->json(['student' => $student], 201);
    }

    public function parseStudents(Request $request, StudentImportService $service)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);

        return response()->json($service->parse($request->file('file')));
    }

    public function importStudents(Request $request, StudentImportService $service)
    {
        $rows = $request->validate(['rows' => ['required', 'array', 'min:1']])['rows'];

        return response()->json(['imported' => $service->commit($rows)]);
    }

    public function destroyStudent(Student $student)
    {
        $student->delete();

        return response()->json(['ok' => true]);
    }

    public function printCards(Request $request)
    {
        $students = Student::query()
            ->when($request->input('student_id'), fn ($q, $id) => $q->where('id', $id))
            ->when($request->string('class')->toString(), fn ($q, $class) => $q->where('class_name', $class))
            ->when($request->string('grade')->toString(), fn ($q, $grade) => $q->where('grade_band', $grade))
            ->get()
            ->map(fn (Student $s) => [
                'id' => $s->id, 'nama' => $s->name, 'kelas' => $s->class_name, 'nisn' => $s->nisn,
                'ruang' => $s->room_name, 'kursi' => $s->seat_number, 'username' => $s->username,
                'password' => $s->cardPassword(), 'nomor_kartu' => $s->exam_card_number,
            ]);

        return response()->json(['cards' => $students]);
    }

    public function storeProctor(Request $request)
    {
        $data = $request->validate([
            'nip' => ['required', 'unique:teachers,nip'],
            'name' => ['required', 'string'],
            'assigned_subject' => ['required', 'exists:subjects,name'],
            'username' => ['required', 'unique:teachers,username'],
            'password' => ['required', 'string', 'min:4'],
        ]);
        $teacher = Teacher::create($data);

        return response()->json(['teacher' => $teacher], 201);
    }

    public function importProctors(Request $request, TeacherImportService $service)
    {
        $rows = $request->validate(['rows' => ['required', 'array', 'min:1']])['rows'];

        return response()->json(['imported' => $service->commit($rows)]);
    }

    public function supervision(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'supervision_classes' => ['array'],
            'supervision_classes.*' => ['exists:school_classes,name'],
            'supervision_subjects' => ['array'],
            'supervision_subjects.*' => [Rule::in(array_merge(['Semua Mapel'], Subject::pluck('name')->all()))],
            'allow_cross_subject_unlock' => ['boolean'],
        ]);
        $teacher->update($data);

        return response()->json(['ok' => true]);
    }

    public function toggleProctor(Teacher $teacher)
    {
        $teacher->update(['is_active' => ! $teacher->is_active]);

        return response()->json(['ok' => true, 'is_active' => $teacher->is_active]);
    }

    public function destroyProctor(Teacher $teacher)
    {
        $teacher->delete();

        return response()->json(['ok' => true]);
    }

    public function schedule(Request $request, Exam $exam, ScheduleService $service)
    {
        $data = $request->validate([
            'scheduled_date' => ['required', 'date'],
            'schedule_order' => ['required', 'integer', 'min:1'],
        ]);
        $service->assertWeekday($data['scheduled_date']);
        $exam->update($data);

        return response()->json(['ok' => true]);
    }

    public function examStatus(Request $request, Exam $exam)
    {
        $data = $request->validate(['status' => ['required', 'in:draft,active,archived']]);
        $exam->update(['status' => $data['status']]);

        return response()->json(['ok' => true]);
    }

    public function destroyExam(Exam $exam)
    {
        abort_unless($exam->isDraft(), 409, 'Hanya paket draft yang dapat dihapus.');
        $exam->delete();

        return response()->json(['ok' => true]);
    }

    public function bulkSessions(Request $request, SessionService $service)
    {
        $data = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
        ]);

        $exam = Exam::findOrFail($data['exam_id']);
        $created = 0;
        foreach ($data['student_ids'] as $studentId) {
            if ($exam->sessions()->where('student_id', $studentId)->exists()) {
                continue;
            }
            $exam->sessions()->create([
                'student_id' => $studentId,
                'question_order' => $exam->questions()->pluck('id')->all(),
                'total_questions' => $exam->questions()->count(),
                'started_at' => now(),
                'expires_at' => now()->addMinutes($exam->duration_minutes),
            ]);
            $created++;
        }

        return response()->json(['created' => $created]);
    }

    public function broadcast(Request $request)
    {
        $data = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'title' => ['required', 'string'],
            'message' => ['required', 'string'],
            'severity' => ['in:info,warning,danger'],
        ]);

        broadcast(new ExamAnnouncement((int) $data['exam_id'], $data['title'], $data['message'], $data['severity']));
        Setting::set('latest_broadcast', $data);

        return response()->json(['ok' => true]);
    }

    public function settings(Request $request)
    {
        if ($request->isMethod('post')) {
            foreach ($request->except(['_token']) as $key => $value) {
                Setting::set($key, $value);
            }
        }

        return response()->json(['settings' => Setting::all()]);
    }

    public function template(string $type)
    {
        abort_unless(in_array($type, ['siswa', 'guru', 'soal'], true), 404);

        $headings = match ($type) {
            'siswa' => StudentImportService::TEMPLATE_HEADERS,
            'guru' => TeacherImportService::TEMPLATE_HEADERS,
            'soal' => QuestionImportService::TEMPLATE_HEADERS,
        };

        return Excel::download(new TemplateExport($headings), "template-{$type}.xlsx");
    }
}
