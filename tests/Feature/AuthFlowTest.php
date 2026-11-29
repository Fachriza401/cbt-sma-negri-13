<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_login_and_open_dashboard(): void
    {
        $student = Student::factory()->create([
            'username' => 'siswa001',
            'password' => 'siswa123',
        ]);

        $this->withSession(['url.intended' => route('admin.dashboard')])
            ->post('/siswa/login', [
            'identity' => 'siswa001',
            'password' => 'siswa123',
        ])->assertRedirect(route('student.dashboard'));

        $this->actingAs($student, 'student')
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertDontSee('Panduan siswa')
            ->assertDontSee('Panduan guru')
            ->assertDontSee($student->name.' · '.$student->class_name);
    }

    public function test_teacher_can_login_and_open_dashboard(): void
    {
        $teacher = Teacher::factory()->create([
            'username' => 'guru001',
            'password' => 'guru123',
        ]);

        $this->withSession(['url.intended' => route('student.dashboard')])
            ->post('/siswa/login', [
            'identity' => 'guru001',
            'password' => 'guru123',
        ])->assertRedirect(route('teacher.dashboard'));

        $this->actingAs($teacher, 'teacher')
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Jenis Ujian')
            ->assertSee('Data Soal')
            ->assertSee('Teks Soal')
            ->assertSee('Daftar Ujian')
            ->assertSee('Hasil Ujian')
            ->assertDontSee('<details open', false)
            ->assertDontSee('API Key');

        $this->get(route('student.dashboard'))->assertRedirect(route('student.login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('student.login'));
    }

    public function test_admin_can_login_and_open_dashboard(): void
    {
        $admin = Admin::factory()->create([
            'username' => 'admin001',
            'password' => 'admin123',
        ]);

        $this->withSession(['url.intended' => route('teacher.dashboard')])
            ->post('/siswa/login', [
            'identity' => 'admin001',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Data Master')
            ->assertSee('Atur Kartu Ujian')
            ->assertSee('Jenis Ujian')
            ->assertSee('Data Soal')
            ->assertSee('Teks Soal')
            ->assertSee('Daftar Ujian')
            ->assertSee('Hasil Ujian')
            ->assertDontSee('<details open', false)
            ->assertDontSee('API Key');

        $subjectsPage = $this->get(route('admin.subjects.index'))->assertOk();
        $this->assertMatchesRegularExpression('/<details\s+open\b/', $subjectsPage->getContent());

        $questionsPage = $this->get(route('admin.questions.index'))->assertOk();
        $this->assertDoesNotMatchRegularExpression('/<details\s+open\b/', $questionsPage->getContent());

        $this->get(route('student.dashboard'))->assertRedirect(route('student.login'));
        $this->get(route('teacher.dashboard'))->assertRedirect(route('student.login'));
    }

    public function test_shared_login_page_shows_only_the_login_form(): void
    {
        $this->get(route('student.login'))
            ->assertOk()
            ->assertSee('Masuk ke Portal CBT')
            ->assertSee('NISN / NIP / Username')
            ->assertSee('Kata sandi')
            ->assertSee('Ingat saya')
            ->assertSee('Tampilkan kata sandi')
            ->assertDontSee('Bukan siswa?')
            ->assertDontSee('Masuk sebagai Guru')
            ->assertDontSee('Masuk Admin')
            ->assertDontSee('Gunakan akun terdaftar')
            ->assertDontSee('Bantuan akses akun')
            ->assertDontSee('Sebelum ujian')
            ->assertDontSee('Portal terpadu')
            ->assertDontSee('Langkah ujian siswa')
            ->assertDontSee('Langkah portal guru')
            ->assertSee('Versi pengembangan website ujian')
            ->assertSee(now()->year . ' SMA NEGERI 13 MEDAN');

        $this->assertStringNotContainsString('kemendikdasmen-wordmark.png', $this->get(route('student.login'))->getContent());
        $this->get(route('teacher.login'))->assertRedirect(route('student.login'));
        $this->get(route('admin.login'))->assertRedirect(route('student.login'));
    }

    public function test_admin_can_login_from_the_shared_form(): void
    {
        $admin = Admin::factory()->create([
            'username' => 'admin-login',
            'password' => 'admin-secret',
        ]);

        $this->post(route('student.login.post'), [
            'identity' => 'admin-login',
            'password' => 'admin-secret',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_remember_me_login_persists_tokens_for_all_account_types(): void
    {
        $accounts = [
            ['model' => Student::class, 'guard' => 'student', 'identity' => 'remember-student'],
            ['model' => Teacher::class, 'guard' => 'teacher', 'identity' => 'remember-teacher'],
            ['model' => Admin::class, 'guard' => 'admin', 'identity' => 'remember-admin'],
        ];

        foreach ($accounts as $entry) {
            $account = $entry['model']::factory()->create([
                'username' => $entry['identity'],
                'password' => 'remember-secret',
            ]);

            $this->post(route('student.login.post'), [
                'identity' => $entry['identity'],
                'password' => 'remember-secret',
                'remember' => 'on',
            ])->assertRedirect(route($entry['guard'].'.dashboard'));

            $this->assertNotEmpty($account->fresh()->getRememberToken());
        }
    }

    public function test_each_role_logs_out_directly_to_the_shared_login(): void
    {
        $student = Student::factory()->create();
        $this->actingAs($student, 'student')
            ->post(route('student.logout'))
            ->assertRedirect(route('student.login'));
        $this->assertGuest('student');

        $teacher = Teacher::factory()->create();
        $this->actingAs($teacher, 'teacher')
            ->post(route('teacher.logout'))
            ->assertRedirect(route('student.login'));
        $this->assertGuest('teacher');

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')
            ->post(route('admin.logout'))
            ->assertRedirect(route('student.login'));
        $this->assertGuest('admin');
    }

    public function test_shared_login_clears_previous_role_guard_and_rejects_ambiguous_credentials(): void
    {
        $student = Student::factory()->create([
            'username' => 'siswa001',
            'password' => 'siswa123',
        ]);
        $admin = Admin::factory()->create([
            'username' => 'admin001',
            'password' => 'admin123',
        ]);

        $this->post(route('student.login.post'), [
            'identity' => 'siswa001',
            'password' => 'siswa123',
        ])->assertRedirect(route('student.dashboard'));

        $this->get(route('teacher.dashboard'))->assertRedirect(route('student.login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('student.login'));

        $this->post(route('student.login.post'), [
            'identity' => 'admin001',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('student.dashboard'))->assertRedirect(route('student.login'));
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('student');

        Student::factory()->create([
            'username' => 'shared001',
            'password' => 'shared123',
        ]);
        Admin::factory()->create([
            'username' => 'shared001',
            'password' => 'shared123',
        ]);

        $this->post(route('student.login.post'), [
            'identity' => 'shared001',
            'password' => 'shared123',
        ])->assertSessionHasErrors('identity');
    }
}
