<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardPrintPopupTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_student_card_print_popup(): void
    {
        $admin = Admin::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.students.cards.popup'))
            ->assertOk()
            ->assertSee('Kartu Login Siswa')
            ->assertSee($student->nisn)
            ->assertSee($student->username);
    }

    public function test_student_index_leaves_card_printing_to_its_dedicated_menu(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.students.index'));

        $response
            ->assertOk()
            ->assertDontSee('Cetak Kartu')
            ->assertDontSee('cbt:open-card-print', false)
            ->assertSee('data-dialog-open="create-student-dialog"', false);
    }

    public function test_card_print_popup_uses_exam_card_and_portrait_photo_dimensions(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.students.cards.popup'))
            ->assertOk()
            ->assertSee('width: 100mm; height: 70mm;', false)
            ->assertSee('width: 20mm; height: 30mm;', false);
    }
}
