<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\RealtimeNotification;
use App\Support\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class PublicController extends Controller
{
    public function bootstrap(): JsonResponse
    {
        $today = Carbon::today('Asia/Jakarta');

        return response()->json([
            'school_name' => Setting::get('school_name'),
            'subtitle' => Setting::get('portal_subtitle'),
            'portal_locked' => (bool) Setting::get('portal_locked', false),
            'portal_lock_message' => Setting::get('portal_lock_message'),
            'allow_student_registration' => (bool) Setting::get('allow_student_registration', false),
            'today' => $today->toDateString(),
            'is_weekday' => $today->isWeekday(),
            'exams' => $today->isWeekday()
                ? Exam::query()->where('scheduled_date', $today->toDateString())
                    ->whereIn('status', ['draft', 'active'])
                    ->orderBy('schedule_order')
                    ->get(['id', 'title', 'subject', 'target_classes', 'duration_minutes', 'status', 'schedule_order'])
                : [],
            'announcements' => RealtimeNotification::query()->latest()->take(5)
                ->get(['title', 'message', 'severity', 'created_at']),
            'latest_broadcast' => Setting::get('latest_broadcast', []),
        ]);
    }
}
