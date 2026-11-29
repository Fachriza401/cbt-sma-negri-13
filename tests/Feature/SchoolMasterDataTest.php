<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolMasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_subject_and_class_catalogs_start_empty_and_are_managed_by_admin(): void
    {
        $this->seed();

        $this->assertSame(0, Subject::count());
        $this->assertSame(0, SchoolClass::count());
        $this->assertSame(0, Student::count());
        $this->assertSame(0, Exam::count());

        $this->actingAs(Admin::factory()->create(), 'admin');

        $this->get(route('admin.subjects.index'))->assertOk()->assertSee('Belum ada mata pelajaran');
        $this->get(route('admin.classes.index'))->assertOk()->assertSee('Belum ada kelas');
        $this->get(route('admin.students.create'))->assertOk()->assertSee('Belum ada data kelas');
        $this->get(route('admin.teachers.create'))->assertOk()->assertSee('Belum ada mapel');
        $this->get(route('admin.students.index'))->assertOk()->assertSee('data-dialog-open="create-student-dialog"', false);
        $this->get(route('admin.teachers.index'))->assertOk()->assertSee('data-dialog-open="create-teacher-dialog"', false);
        $this->get(route('admin.classes.index'))->assertOk()->assertSee('data-dialog-open="create-class-dialog"', false);
        $this->get(route('admin.exams.index'))->assertOk()->assertSee('Belum ada data kelas');

        $this->post(route('admin.subjects.store'), ['name' => 'Bahasa Indonesia'])
            ->assertRedirect(route('admin.subjects.index'));
        $this->post(route('admin.classes.store'), ['name' => 'X IPA 1', 'grade_level' => 'X'])
            ->assertRedirect(route('admin.classes.index'));

        $subject = Subject::firstOrFail();
        $schoolClass = SchoolClass::firstOrFail();

        $this->put(route('admin.subjects.update', $subject), ['name' => 'Bahasa Indonesia Lanjut'])
            ->assertRedirect(route('admin.subjects.index'));
        $this->put(route('admin.classes.update', $schoolClass), ['name' => 'X IPA A', 'grade_level' => 'X'])
            ->assertRedirect(route('admin.classes.index'));

        $this->delete(route('admin.subjects.destroy', $subject->fresh()))
            ->assertRedirect(route('admin.subjects.index'));
        $this->delete(route('admin.classes.destroy', $schoolClass->fresh()))
            ->assertRedirect(route('admin.classes.index'));

        $this->assertDatabaseCount('subjects', 0);
        $this->assertDatabaseCount('school_classes', 0);
    }

    public function test_renaming_master_data_updates_existing_references_and_referenced_values_cannot_be_deleted(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $subject = Subject::create(['name' => 'Biologi']);
        $schoolClass = SchoolClass::create(['name' => 'XI IPA A', 'grade_level' => 'XI']);
        $teacher = Teacher::factory()->create([
            'assigned_subject' => $subject->name,
            'supervision_classes' => [$schoolClass->name],
            'supervision_subjects' => [$subject->name],
        ]);
        $student = Student::factory()->create(['class_name' => $schoolClass->name, 'grade_band' => 'XI']);
        $exam = Exam::factory()->create([
            'subject' => $subject->name,
            'target_classes' => [$schoolClass->name],
            'grade_level' => 'XI',
        ]);

        $this->put(route('admin.subjects.update', $subject), ['name' => 'Biologi Terapan'])
            ->assertRedirect(route('admin.subjects.index'));
        $this->put(route('admin.classes.update', $schoolClass), ['name' => 'XI Sains A', 'grade_level' => 'XII'])
            ->assertRedirect(route('admin.classes.index'));

        $this->assertSame('Biologi Terapan', $teacher->fresh()->assigned_subject);
        $this->assertSame(['Biologi Terapan'], $teacher->fresh()->supervision_subjects);
        $this->assertSame('Biologi Terapan', $exam->fresh()->subject);
        $this->assertSame(['XI Sains A'], $teacher->fresh()->supervision_classes);
        $this->assertSame('XI Sains A', $student->fresh()->class_name);
        $this->assertSame('XII', $student->fresh()->grade_band);
        $this->assertSame(['XI Sains A'], $exam->fresh()->target_classes);
        $this->assertSame('XII', $exam->fresh()->grade_level);

        $this->from(route('admin.subjects.index'))
            ->delete(route('admin.subjects.destroy', $subject->fresh()))
            ->assertRedirect(route('admin.subjects.index'))
            ->assertSessionHas('error');
        $this->from(route('admin.classes.index'))
            ->delete(route('admin.classes.destroy', $schoolClass->fresh()))
            ->assertRedirect(route('admin.classes.index'))
            ->assertSessionHas('error');
    }

    public function test_subject_and_class_choices_are_live_and_invalid_choices_are_rejected(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        Subject::create(['name' => 'Kimia']);
        SchoolClass::create(['name' => 'XII IPA 2', 'grade_level' => 'XII']);

        $this->get(route('admin.teachers.create'))
            ->assertOk()
            ->assertSee('Kimia');
        $this->get(route('admin.students.create'))
            ->assertOk()
            ->assertSee('XII IPA 2');
        $this->get(route('admin.exams.index'))
            ->assertOk()
            ->assertSee('Kimia')
            ->assertSee('XII IPA 2');
        $this->get(route('admin.sessions.index'))
            ->assertOk()
            ->assertSee('XII IPA 2');

        $this->post(route('admin.teachers.store'), [
            'nip' => '123456789',
            'name' => 'Guru Uji',
            'assigned_subject' => 'Matematika yang belum didaftarkan',
            'username' => 'guru-uji',
            'password' => 'password123',
        ])->assertSessionHasErrors('assigned_subject');

        $this->post(route('admin.exams.store'), [
            'title' => 'Ujian tanpa mapel valid',
            'subject' => 'Matematika yang belum didaftarkan',
            'duration_minutes' => 60,
            'max_violations' => 3,
            'target_classes' => ['Kelas yang belum didaftarkan'],
        ])->assertSessionHasErrors(['subject', 'target_classes.0']);

        $this->post(route('admin.students.store'), [
            'nisn' => '1234567890',
            'name' => 'Siswa Uji',
            'class_name' => 'Kelas yang belum didaftarkan',
            'username' => 'siswa-uji',
            'password' => 'password123',
        ])->assertSessionHasErrors('class_name');
    }
}
