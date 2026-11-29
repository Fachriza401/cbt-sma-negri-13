<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectInPlaceCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_subject_page_offers_modal_only_form_with_icon_actions(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $subject = Subject::create(['name' => 'Biologi']);

        $this->get(route('admin.subjects.index'))
            ->assertOk()
            ->assertSee('Tambah Mata Pelajaran')
            ->assertSee('id="subject-modal-title"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('Batal')
            ->assertDontSee('Tampilan form')
            ->assertDontSee('Inline')
            ->assertSee('title="Edit"', false)
            ->assertSee('title="Hapus"', false)
            ->assertSee('data-name="Biologi"', false)
            ->assertDontSee(route('admin.subjects.create'))
            ->assertDontSee(route('admin.subjects.edit', $subject));
    }

    public function test_subject_can_be_created_without_leaving_the_index_page(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');

        $response = $this->postJson(route('admin.subjects.store'), ['name' => 'Matematika']);

        $response->assertOk()
            ->assertJsonPath('message', 'Mata pelajaran ditambahkan.');
        $this->assertStringContainsString('id="subject-list"', $response->json('list'));
        $this->assertStringContainsString('data-name="Matematika"', $response->json('list'));
        $this->assertDatabaseHas('subjects', ['name' => 'Matematika']);

        $this->postJson(route('admin.subjects.store'), ['name' => 'Matematika'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');
        $this->assertDatabaseCount('subjects', 1);
    }

    public function test_subject_can_be_edited_and_deleted_in_place(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $subject = Subject::create(['name' => 'Biologi']);
        $deletable = Subject::create(['name' => 'Kimia']);
        $teacher = Teacher::factory()->create(['assigned_subject' => 'Biologi']);

        $update = $this->putJson(route('admin.subjects.update', $subject), ['name' => 'Biologi Terapan']);

        $update->assertOk()
            ->assertJsonPath('message', 'Mata pelajaran diperbarui.');
        $this->assertStringContainsString('data-name="Biologi Terapan"', $update->json('list'));
        $this->assertStringNotContainsString('data-name="Biologi"', $update->json('list'));
        $this->assertSame('Biologi Terapan', $teacher->fresh()->assigned_subject);

        $delete = $this->deleteJson(route('admin.subjects.destroy', $deletable));

        $delete->assertOk()
            ->assertJsonPath('message', 'Mata pelajaran dihapus.');
        $this->assertStringNotContainsString('data-name="Kimia"', $delete->json('list'));
        $this->assertDatabaseMissing('subjects', ['id' => $deletable->id]);
    }

    public function test_in_place_delete_reports_subjects_that_are_still_in_use(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $subject = Subject::create(['name' => 'Fisika']);
        Teacher::factory()->create(['assigned_subject' => 'Fisika']);

        $this->deleteJson(route('admin.subjects.destroy', $subject))
            ->assertStatus(422)
            ->assertJsonPath('message', 'Mapel tidak dapat dihapus karena masih digunakan oleh paket ujian atau penugasan guru.');

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'name' => 'Fisika']);
    }
}
