<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\RealtimeNotification;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const PERIODS = [
        '2026/2027-ganjil' => '2026/2027 · Ganjil',
        '2025/2026-genap' => '2025/2026 · Genap',
        '2025/2026-ganjil' => '2025/2026 · Ganjil',
    ];

    private const PERIOD_RANGES = [
        '2026/2027-ganjil' => ['2026-07-01', '2026-12-31'],
        '2025/2026-genap' => ['2026-01-01', '2026-06-30'],
        '2025/2026-ganjil' => ['2025-07-01', '2025-12-31'],
    ];

    public function index(Request $request)
    {
        $period = $request->query('periode', array_key_first(self::PERIODS));
        if (! array_key_exists($period, self::PERIODS)) {
            $period = array_key_first(self::PERIODS);
        }

        [$periodStart, $periodEnd] = self::PERIOD_RANGES[$period];
        $scores = $this->scoreAverages($periodStart, $periodEnd);
        $statusCounts = $this->participantStatusCounts($periodStart, $periodEnd);
        $participantTotal = array_sum($statusCounts);

        $sessions = $this->todaySessions();

        return view('admin.dashboard', [
            'studentCount' => Student::count(),
            'teacherCount' => Teacher::count(),
            'examActive' => Exam::query()->where('status', ExamStatus::Active->value)->count(),
            'examDraft' => Exam::query()->where('status', ExamStatus::Draft->value)->count(),
            'sessionActive' => ExamSession::query()->where('status', SessionStatus::Active->value)->count(),
            'sessionLocked' => ExamSession::query()->where('status', SessionStatus::Locked->value)->count(),
            'notifications' => RealtimeNotification::query()->latest()->take(8)->get(),
            'periods' => self::PERIODS,
            'period' => $period,
            'periodLabel' => self::PERIODS[$period],
            'scoreLabels' => array_keys($scores),
            'scoreValues' => array_values($scores),
            'statusLabels' => array_keys($statusCounts),
            'statusValues' => array_values($statusCounts),
            'participantTotal' => $participantTotal,
            'scoresAreSample' => false,
            'statusAreSample' => false,
            'sessionsAreSample' => false,
            'todaySessions' => $sessions['items'],
        ]);
    }

    private function scoreAverages(string $periodStart, string $periodEnd): array
    {
        return ExamSession::query()
            ->join('exams', 'exams.id', '=', 'exam_sessions.exam_id')
            ->where('exam_sessions.status', SessionStatus::Submitted->value)
            ->whereNotNull('exam_sessions.score')
            ->whereBetween('exams.scheduled_date', [$periodStart, $periodEnd])
            ->selectRaw('exams.subject as subject, ROUND(AVG(exam_sessions.score), 1) as average')
            ->groupBy('exams.subject')
            ->orderBy('exams.subject')
            ->pluck('average', 'subject')
            ->map(fn ($value) => (float) $value)
            ->all();
    }

    private function participantStatusCounts(string $periodStart, string $periodEnd): array
    {
        $exams = Exam::query()
            ->whereBetween('scheduled_date', [$periodStart, $periodEnd])
            ->get(['id', 'status', 'target_classes']);
        $examIds = $exams->pluck('id');
        $sessions = ExamSession::query()->whereIn('exam_id', $examIds);
        $submitted = (clone $sessions)->where('status', SessionStatus::Submitted->value)->count();
        $working = (clone $sessions)->where('status', SessionStatus::Active->value)->count();
        $locked = (clone $sessions)->where('status', SessionStatus::Locked->value)->count();

        $classes = $exams
            ->where('status', ExamStatus::Active)
            ->flatMap(fn (Exam $exam) => $exam->target_classes ?? [])
            ->filter()
            ->unique()
            ->values();

        $expected = $classes->isNotEmpty() ? Student::query()->whereIn('class_name', $classes)->count() : 0;
        $expected = max($expected, $submitted + $working + $locked);

        return [
            'Selesai' => $submitted,
            'Mengerjakan' => $working,
            'Belum Mulai' => max(0, $expected - $submitted - $working - $locked),
            'Terkunci' => $locked,
        ];
    }

    private function todaySessions(): array
    {
        $exams = Exam::query()
            ->whereDate('scheduled_date', now()->toDateString())
            ->orWhere('status', ExamStatus::Active->value)
            ->orderBy('schedule_order')
            ->limit(5)
            ->get();

        if ($exams->isEmpty()) {
            return ['sample' => false, 'items' => []];
        }

        return [
            'sample' => false,
            'items' => $exams->map(function (Exam $exam) {
                $start = 8 + (max(1, (int) $exam->schedule_order) - 1) * 2;
                $isActive = $exam->status === ExamStatus::Active;
                $isDraft = $exam->status === ExamStatus::Draft;

                return [
                    'title' => $exam->title,
                    'classes' => implode(', ', $exam->target_classes ?? []),
                    'time' => sprintf('%02d:00 - %02d:30', $start, $start + 1),
                    'status' => $exam->status instanceof ExamStatus ? $exam->status->label() : 'Draft',
                    'status_tone' => $isActive ? 'emerald' : ($isDraft ? 'sky' : 'slate'),
                    'url' => route('admin.exams.show', $exam),
                ];
            })->all(),
        ];
    }

}
