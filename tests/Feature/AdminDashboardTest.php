<?php

namespace Tests\Feature;

use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Models\Admin;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_live_stats_and_period_aware_empty_states(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Portal')
            ->assertSee('Total Siswa')
            ->assertSee('Total Guru')
            ->assertSee('Paket Aktif')
            ->assertSee('Paket Draft')
            ->assertSee('Sesi Berjalan')
            ->assertSee('Sesi Terkunci')
            ->assertSee('Rata-Rata Nilai per Mata Pelajaran')
            ->assertSee('Status Peserta Ujian')
            ->assertSee('Notifikasi Terbaru')
            ->assertSee('Sesi Ujian Hari Ini')
            ->assertSee('Tahun Ajaran / Semester')
            ->assertSee('id="periode"', false)
            ->assertSee('Belum ada nilai ujian pada periode ini.')
            ->assertSee('Belum ada data peserta ujian pada periode ini.')
            ->assertDontSee('<canvas', false)
            ->assertDontSee('adminDashboardCharts')
            ->assertDontSee('Memuat grafik')
            ->assertDontSee('Data contoh')
            ->assertSee('Belum ada notifikasi tersimpan.')
            ->assertDontSee('Tautan Cepat');
    }

    public function test_dashboard_uses_real_scores_participants_and_todays_sessions(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');

        $exam = Exam::factory()->create([
            'title' => 'UAS Matematika',
            'subject' => 'Matematika',
            'status' => ExamStatus::Active->value,
            'scheduled_date' => '2026-10-10',
            'target_classes' => ['X Test'],
            'schedule_order' => 1,
        ]);
        $student = Student::factory()->create(['class_name' => 'X Test']);

        ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'status' => SessionStatus::Submitted,
            'score' => 88,
            'correct_count' => 22,
            'total_questions' => 25,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('scoresAreSample', false)
            ->assertViewHas('statusAreSample', false)
            ->assertViewHas('sessionsAreSample', false)
            ->assertViewHas('scoreLabels', fn (array $labels) => in_array('Matematika', $labels, true))
            ->assertViewHas('scoreValues', fn (array $values) => $values[0] === 88.0)
            ->assertViewHas('statusLabels', fn (array $labels) => in_array('Belum Mulai', $labels, true))
            ->assertViewHas('statusValues', fn (array $values) => in_array(0, $values, true))
            ->assertViewHas('todaySessions', fn (array $sessions) => $sessions[0]['title'] === 'UAS Matematika')
            ->assertDontSee('>Data contoh<', false);
    }

    public function test_dashboard_filters_scores_and_participants_by_academic_period(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $student = Student::factory()->create(['class_name' => 'X Test']);
        $exam = Exam::factory()->create([
            'subject' => 'Matematika',
            'status' => ExamStatus::Active->value,
            'scheduled_date' => '2026-03-10',
            'target_classes' => ['X Test'],
        ]);
        ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'status' => SessionStatus::Submitted,
            'score' => 80,
            'correct_count' => 20,
            'total_questions' => 25,
        ]);

        $this->get(route('admin.dashboard', ['periode' => '2025/2026-genap']))
            ->assertOk()
            ->assertViewHas('scoreLabels', fn (array $labels) => in_array('Matematika', $labels, true))
            ->assertViewHas('participantTotal', 1);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('scoreLabels', fn (array $labels) => ! in_array('Matematika', $labels, true))
            ->assertViewHas('participantTotal', 0);
    }

    public function test_dashboard_period_filter_is_reflected_in_view(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');

        $this->get(route('admin.dashboard', ['periode' => '2025/2026-genap']))
            ->assertOk()
            ->assertViewHas('period', '2025/2026-genap')
            ->assertSee('2025/2026 · Genap');
    }
}
