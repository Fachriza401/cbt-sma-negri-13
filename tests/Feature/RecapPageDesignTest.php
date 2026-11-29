<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapPageDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_teacher_recap_pages_use_school_brand_and_solid_actions(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.recap.index'))
            ->assertOk()
            ->assertSee('images/sman13-crest.jpeg')
            ->assertSee('bg-sky-700', false)
            ->assertSee('Ekspor Excel')
            ->assertSee('Terapkan')
            ->assertDontSee('bg-gradient', false)
            ->assertDontSee('alt=""', false)
            ->assertDontSee('value="Ruang 1"', false)
            ->assertSee('min-w-0 flex-wrap', false)
            ->assertSee('@click="drawer = false" aria-label="Tutup menu"', false)
            ->assertDontSee('aria-label="Tutup menu">Tutup</button>', false);

        SchoolClass::create(['name' => 'X IPA 1', 'grade_level' => 'X']);
        Student::factory()->create([
            'class_name' => 'X IPA 1',
            'room_name' => 'Lab Ujian',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.recap.index'))
            ->assertOk()
            ->assertSee('value="X IPA 1"', false)
            ->assertSee('value="Lab Ujian"', false);

        $teacher = Teacher::factory()->create();

        $this->actingAs($teacher, 'teacher')
            ->get(route('teacher.recap.index'))
            ->assertOk()
            ->assertSee('images/sman13-crest.jpeg')
            ->assertSee('bg-sky-700', false)
            ->assertSee('Ekspor Excel')
            ->assertSee('Terapkan')
            ->assertDontSee('bg-gradient', false)
            ->assertDontSee('alt=""', false)
            ->assertSee('min-w-0 flex-wrap', false)
            ->assertSee('@click="drawer = false" aria-label="Tutup menu"', false)
            ->assertDontSee('aria-label="Tutup menu">Tutup</button>', false);
    }
}
