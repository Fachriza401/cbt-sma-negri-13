<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\RealtimeNotification;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth('teacher')->user();
        $classes = $teacher->supervision_classes ?? [];
        if ($teacher->homeroom_class) {
            $classes = array_values(array_unique([...$classes, $teacher->homeroom_class]));
        }

        $sessions = ExamSession::query()
            ->with(['student', 'exam'])
            ->join('students', 'students.id', '=', 'exam_sessions.student_id')
            ->select('exam_sessions.*')
            ->whereIn('students.class_name', $classes)
            ->latest()
            ->take(12)
            ->get();

        $notificationQuery = RealtimeNotification::query()
            ->where(function ($q) use ($teacher, $classes) {
                $q->whereHas('exam', fn ($exam) => $exam->where('teacher_id', $teacher->id));
                if ($classes !== []) {
                    $q->orWhereIn('class_name', $classes);
                }
                if ($teacher->homeroom_class) {
                    $q->orWhere('class_name', $teacher->homeroom_class);
                }
            });

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'exams' => Exam::query()
                ->where('teacher_id', $teacher->id)
                ->orderBy('scheduled_date')
                ->take(8)->get(),
            'sessions' => $sessions,
            'activeCount' => (clone $sessions)->where('status->value', 'active')->count(),
            'lockedCount' => (clone $sessions)->where('status->value', 'locked')->count(),
            'notifications' => $notificationQuery->latest()->take(6)->get(),
        ]);
    }
}
