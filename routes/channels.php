<?php

use App\Models\Admin;
use App\Models\ExamSession;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

$actor = fn () => collect(['student', 'teacher', 'admin'])
    ->map(fn (string $guard) => Auth::guard($guard)->user())
    ->filter()
    ->first();

Broadcast::channel('session.{sessionId}', function ($user, string $sessionId) use ($actor) {
    $current = $actor();
    $session = ExamSession::find($sessionId);

    if (! $current || ! $session) {
        return false;
    }

    if ($current instanceof Student) {
        return $session->student_id === $current->id;
    }

    if ($current instanceof Teacher) {
        return $session->exam->teacher_id === $current->id
            || $current->supervisesClass($session->student->class_name);
    }

    return $current instanceof Admin;
}, ['guards' => ['student', 'teacher', 'admin']]);

Broadcast::channel('exam.{examId}', function ($user, int $examId) use ($actor) {
    $current = $actor();

    if (! $current) {
        return false;
    }

    if ($current instanceof Admin) {
        return true;
    }

    if ($current instanceof Teacher) {
        return true;
    }

    return $current instanceof Student
        && ExamSession::query()->where('exam_id', $examId)->where('student_id', $current->id)->exists();
}, ['guards' => ['student', 'teacher', 'admin']]);

Broadcast::channel('proctors', fn ($user) => $actor() instanceof Teacher || $actor() instanceof Admin, ['guards' => ['teacher', 'admin']]);
