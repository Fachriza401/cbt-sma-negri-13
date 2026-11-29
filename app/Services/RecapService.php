<?php

namespace App\Services;

use App\Models\ExamSession;
use App\Models\SessionViolation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RecapService
{
    public function query(array $filters = []): Builder
    {
        return ExamSession::query()
            ->with(['student', 'exam'])
            ->join('students', 'students.id', '=', 'exam_sessions.student_id')
            ->join('exams', 'exams.id', '=', 'exam_sessions.exam_id')
            ->select('exam_sessions.*')
            ->when(! empty($filters['grade']), fn (Builder $q) => $q->where('students.grade_band', $filters['grade']))
            ->when(! empty($filters['class']), fn (Builder $q) => $q->where('students.class_name', $filters['class']))
            ->when(! empty($filters['room']), fn (Builder $q) => $q->where('students.room_name', $filters['room']))
            ->when(! empty($filters['exam_id']), fn (Builder $q) => $q->where('exam_sessions.exam_id', $filters['exam_id']))
            ->when(! empty($filters['search']), function (Builder $q) use ($filters) {
                $term = '%'.$filters['search'].'%';
                $q->where(fn (Builder $inner) => $inner
                    ->where('students.name', 'like', $term)
                    ->orWhere('students.nisn', 'like', $term)
                    ->orWhere('students.username', 'like', $term));
            })
            ->latest('exam_sessions.created_at');
    }

    public function stats(Builder $query): array
    {
        $sessions = (clone $query)->get();
        $scores = $sessions->whereNotNull('score')->pluck('score');

        return [
            'average' => $scores->isNotEmpty() ? (int) round($scores->avg()) : 0,
            'highest' => $scores->isNotEmpty() ? (int) $scores->max() : 0,
            'lowest' => $scores->isNotEmpty() ? (int) $scores->min() : 0,
            'submitted' => $sessions->filter(fn ($s) => $s->isSubmitted())->count(),
            'active' => $sessions->filter(fn ($s) => $s->isActive())->count(),
            'locked' => $sessions->filter(fn ($s) => $s->isLocked())->count(),
            'total' => $sessions->count(),
            'violations' => (int) SessionViolation::query()
                ->whereIn('exam_session_id', $sessions->pluck('id'))
                ->count(),
        ];
    }

    public function rows(Builder $query): Collection
    {
        return (clone $query)->get()->map(fn (ExamSession $session) => [
            'Nama Siswa' => $session->student->name,
            'NISN' => $session->student->nisn,
            'Kelas' => $session->student->class_name,
            'Ruang' => $session->student->room_name,
            'Paket Ujian' => $session->exam->title,
            'Mapel' => $session->exam->subject,
            'Status' => $session->status->label(),
            'Nilai' => $session->score,
            'Benar' => $session->correct_count,
            'Total Soal' => $session->total_questions,
            'Pelanggaran' => $session->violations()->count(),
            'Dikumpulkan' => $session->submitted_at?->format('Y-m-d H:i:s'),
        ]);
    }
}
