<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SchoolFaviconTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_crest_is_the_favicon_across_public_and_role_pages(): void
    {
        foreach (['home', 'student.login', 'guides.student', 'guides.teacher'] as $routeName) {
            $this->assertSchoolFavicon($this->get(route($routeName))->assertOk());
        }

        $student = Student::factory()->create();
        $this->actingAs($student, 'student');
        $this->assertSchoolFavicon($this->get(route('student.dashboard'))->assertOk());

        $teacher = Teacher::factory()->create();
        $this->actingAs($teacher, 'teacher');
        $this->assertSchoolFavicon($this->get(route('teacher.dashboard'))->assertOk());

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');
        $this->assertSchoolFavicon($this->get(route('admin.dashboard'))->assertOk());
        $this->assertSchoolFavicon($this->get(route('admin.students.cards'))->assertOk());
        $this->assertSchoolFavicon($this->get(route('admin.students.cards.popup'))->assertOk());
    }

    private function assertSchoolFavicon(TestResponse $response): void
    {
        $response
            ->assertSee('<link rel="icon" type="image/jpeg" href="', false)
            ->assertSee('images/sman13-crest.jpeg');
    }
}
