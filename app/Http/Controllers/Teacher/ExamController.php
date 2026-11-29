<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\ExamStatus;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Services\ImageUploadService;
use App\Services\ScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class ExamController extends Controller
{
    public function index()
    {
        $teacher = auth('teacher')->user();

        return view('teacher.exams.index', [
            'exams' => Exam::query()
                ->where('teacher_id', $teacher->id)
                ->orderBy('scheduled_date')
                ->paginate(20),
            'newExam' => new Exam,
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'subjects' => Subject::orderBy('name')->pluck('name'),
            'grades' => SchoolClass::query()->whereNotNull('grade_level')->distinct()->orderBy('grade_level')->pluck('grade_level'),
        ]);
    }

    public function create()
    {
        abort(403, 'Paket ujian ditentukan oleh Admin.');
    }

    public function store(Request $request, ScheduleService $schedule)
    {
        abort(403, 'Pembuatan paket ujian hanya dapat dilakukan oleh Admin.');
    }

    public function edit(Exam $exam)
    {
        $this->authorizeExam($exam);
        abort(403, 'Pengaturan paket ujian hanya dapat dilakukan oleh Admin.');
    }

    public function update(Request $request, Exam $exam, ScheduleService $schedule)
    {
        $this->authorizeExam($exam);
        abort(403, 'Pengaturan paket ujian hanya dapat dilakukan oleh Admin.');
    }

    public function status(Request $request, Exam $exam)
    {
        $this->authorizeExam($exam);
        abort(403, 'Status paket ujian hanya dapat diubah oleh Admin.');
    }

    public function questions(Exam $exam)
    {
        $this->authorizeExam($exam);

        return view('teacher.questions.index', [
            'exam' => $exam,
            'questions' => $exam->questions()->get(),
            'newQuestion' => new Question,
        ]);
    }

    public function questionBank()
    {
        $exams = Exam::query()
            ->where('teacher_id', auth('teacher')->id())
            ->withCount('questions')
            ->orderBy('scheduled_date')
            ->paginate(20);

        return view('teacher.questions.bank', ['exams' => $exams]);
    }

    public function textQuestions()
    {
        $questions = Question::query()
            ->whereHas('exam', fn ($query) => $query->where('teacher_id', auth('teacher')->id()))
            ->with('exam')
            ->orderBy('exam_id')
            ->orderBy('order_index')
            ->paginate(25);

        return view('teacher.questions.text-index', ['questions' => $questions]);
    }

    public function createQuestion(Exam $exam)
    {
        $this->assertDraft($exam);

        return view('teacher.questions.form', [
            'exam' => $exam,
            'question' => new Question,
        ]);
    }

    public function storeQuestion(Request $request, Exam $exam, ImageUploadService $images)
    {
        $this->assertDraft($exam);
        $data = $this->validateQuestion($request);
        $data['exam_id'] = $exam->id;
        $data['order_index'] = $exam->questions()->max('order_index') + 1;

        if ($request->hasFile('image')) {
            $request->validate(['image' => ['file', 'image', 'max:2048']]);
            $data['image_path'] = $images->store($request->file('image'));
            $data['image_caption'] = $data['image_caption'] ?: null;
        }

        Question::create($data);

        return redirect()->route('teacher.exams.questions', $exam)->with('success', 'Soal ditambahkan.');
    }

    public function editQuestion(Exam $exam, Question $question)
    {
        $this->assertDraft($exam);
        abort_unless($question->exam_id === $exam->id, 404);

        return view('teacher.questions.form', ['exam' => $exam, 'question' => $question]);
    }

    public function updateQuestion(Request $request, Exam $exam, Question $question, ImageUploadService $images)
    {
        $this->assertDraft($exam);
        abort_unless($question->exam_id === $exam->id, 404);
        $data = $this->validateQuestion($request);

        if ($request->hasFile('image')) {
            $request->validate(['image' => ['file', 'image', 'max:2048']]);
            $data['image_path'] = $images->store($request->file('image'));
        }

        $question->update($data);

        return redirect()->route('teacher.exams.questions', $exam)->with('success', 'Soal diperbarui.');
    }

    public function destroyQuestion(Exam $exam, Question $question)
    {
        $this->assertDraft($exam);
        abort_unless($question->exam_id === $exam->id, 404);
        $question->delete();

        return back()->with('success', 'Soal dihapus.');
    }

    public function bulkQuestions(Request $request, Exam $exam)
    {
        $this->assertDraft($exam);
        $data = $request->validate([
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.prompt' => ['required', 'string'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            'questions.*.correct_option_id' => ['required', 'string'],
            'questions.*.weight' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($data, $exam) {
            $index = $exam->questions()->max('order_index') ?? 0;
            foreach ($data['questions'] as $item) {
                $index++;
                Question::create([
                    'exam_id' => $exam->id,
                    'subject_topic' => $item['subject_topic'] ?? null,
                    'prompt' => $item['prompt'],
                    'image_path' => $item['image_path'] ?? null,
                    'image_caption' => $item['image_caption'] ?? null,
                    'options' => $item['options'],
                    'correct_option_id' => $item['correct_option_id'],
                    'weight' => $item['weight'],
                    'explanation' => $item['explanation'] ?? null,
                    'order_index' => $index,
                ]);
            }
        });

        return redirect()->route('teacher.exams.questions', $exam)->with('success', 'Soal massal disimpan ke paket draft.');
    }

    protected function assertDraft(Exam $exam): void
    {
        $this->authorizeExam($exam);

        if (! $exam->isDraft()) {
            throw new ConflictHttpException('Paket ujian aktif/arsip terkunci. Soal tidak dapat diubah.');
        }
    }

    protected function authorizeExam(Exam $exam): void
    {
        $teacherId = auth('teacher')->id();
        abort_unless($exam->teacher_id === $teacherId, 403, 'Paket ini tidak ditugaskan kepada Anda.');
    }

    protected function validateQuestion(Request $request): array
    {
        return $request->validate([
            'subject_topic' => ['nullable', 'string', 'max:120'],
            'prompt' => ['required', 'string'],
            'image_caption' => ['nullable', 'string', 'max:200'],
            'options' => ['required', 'array', 'min:2'],
            'options.A' => ['required_with:options', 'string', 'nullable'],
            'correct_option_id' => ['required', 'string'],
            'weight' => ['required', 'integer', 'min:1'],
            'explanation' => ['nullable', 'string'],
        ]);
    }

    protected function validateExam(Request $request, bool $update = false): array
    {
        return $request->validate([
            'token' => [$update ? 'nullable' : 'required', 'string', 'max:30', 'unique:exams,token'.($update ? ','.$request->route('exam')->id : '')],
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
            'shuffle_questions' => ['boolean'],
            'shuffle_options' => ['boolean'],
            'show_result_immediately' => ['boolean'],
        ]);
    }
}
