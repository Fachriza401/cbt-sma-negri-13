<?php

namespace Tests\Feature;

use App\Enums\ExamStatus;
use App\Models\Admin;
use App\Models\Exam;
use App\Models\Question;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudDialogViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_add_and_edit_forms_render_as_dialogs(): void
    {
        $admin = Admin::factory()->create();
        $student = Student::factory()->create();
        $teacher = Teacher::factory()->create();
        $schoolClass = SchoolClass::create(['name' => 'X Test', 'grade_level' => 'X']);
        Subject::create(['name' => 'Matematika']);
        $exam = Exam::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.students.index'))
            ->assertOk()
            ->assertSee('id="create-student-dialog"', false)
            ->assertSee(route('admin.students.update', $student), false);

        $this->get(route('admin.teachers.index'))
            ->assertOk()
            ->assertSee('id="create-teacher-dialog"', false)
            ->assertSee('id="create-teacher-password"', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-label="Tampilkan kata sandi"', false)
            ->assertSee('id="edit-teacher-supervision-dialog"', false)
            ->assertSee(route('admin.teachers.update', $teacher), false);

        $this->get(route('admin.teachers.create'))
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-label="Tampilkan kata sandi"', false);

        $this->get(route('admin.classes.index'))
            ->assertOk()
            ->assertSee('id="create-class-dialog"', false)
            ->assertSee(route('admin.classes.update', $schoolClass), false);

        $this->get(route('admin.exams.index'))
            ->assertOk()
            ->assertSee('id="create-admin-exam-dialog"', false);

        $this->get(route('admin.exams.show', $exam))
            ->assertOk()
            ->assertSee('id="edit-admin-exam-dialog"', false)
            ->assertSee('id="edit-admin-exam-schedule"', false);

        $this->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('id="edit-admin-settings"', false);

        $this->get(route('admin.questions.index'))
            ->assertOk()
            ->assertSee('Data Soal Semua Paket');

        $this->get(route('admin.questions.text'))
            ->assertOk()
            ->assertSee('Teks Pertanyaan');
    }

    public function test_teacher_exam_and_question_forms_render_as_dialogs(): void
    {
        $teacher = Teacher::factory()->create();
        $exam = Exam::factory()->create([
            'teacher_id' => $teacher->id,
            'status' => ExamStatus::Draft->value,
        ]);
        $question = Question::factory()->for($exam)->create();
        $unassignedExam = Exam::factory()->create(['teacher_id' => null]);

        $this->actingAs($teacher, 'teacher')
            ->get(route('teacher.exams.index'))
            ->assertOk()
            ->assertSee('Paket yang harus dilengkapi soal', false)
            ->assertDontSee('Buat Paket', false);

        $this->get(route('teacher.questions.bank'))
            ->assertOk()
            ->assertSee($exam->title)
            ->assertSee(route('teacher.exams.questions', $exam), false);

        $this->get(route('teacher.questions.text'))
            ->assertOk()
            ->assertSee($question->prompt);

        $this->get(route('teacher.import.form', $unassignedExam))
            ->assertForbidden();

        $this->get(route('teacher.exams.questions', $exam))
            ->assertOk()
            ->assertSee('id="create-teacher-question-dialog"', false)
            ->assertSee(route('teacher.questions.update', [$exam, $question]), false);
    }
}
