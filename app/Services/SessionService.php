<?php

namespace App\Services;

use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Events\SessionKicked;
use App\Events\SessionStatusChanged;
use App\Events\ViolationRecorded;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\RealtimeNotification;
use App\Models\SessionViolation;
use App\Models\Student;
use App\Support\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SessionService
{
    public function __construct(protected ScoringService $scoring) {}

    public function join(Student $student, Exam $exam, array $device = []): ExamSession
    {
        if (! Setting::get('allow_student_exam_login', true)) {
            throw ValidationException::withMessages([
                'token' => 'Login ujian sedang dijeda oleh Admin. Sesi yang sudah aktif tidak terputus.',
            ]);
        }

        if ($exam->status !== ExamStatus::Active) {
            throw ValidationException::withMessages(['token' => 'Paket ujian belum aktif atau sudah ditutup.']);
        }

        if (! $exam->targetsClass($student->class_name)) {
            throw ValidationException::withMessages(['token' => 'Kelas Anda tidak termasuk dalam sasaran ujian ini.']);
        }

        return DB::transaction(function () use ($student, $exam, $device) {
            $session = ExamSession::query()
                ->where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->first();

            if ($session?->isSubmitted()) {
                throw ValidationException::withMessages(['token' => 'Ujian ini sudah Anda kumpulkan.']);
            }

            if (! $session) {
                $questionIds = $exam->questions()->pluck('id')->all();

                if ($exam->shuffle_questions) {
                    shuffle($questionIds);
                }

                $optionOrders = [];
                if ($exam->shuffle_options) {
                    foreach ($exam->questions as $question) {
                        $keys = array_keys($question->options ?? []);
                        shuffle($keys);
                        $optionOrders[$question->id] = $keys;
                    }
                }

                $session = ExamSession::create([
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'status' => SessionStatus::Active,
                    'session_epoch' => 1,
                    'active_socket_token' => Str::random(48),
                    'device_id' => $device['device_id'] ?? null,
                    'device_platform' => $device['platform'] ?? null,
                    'user_agent_summary' => Str::limit($device['user_agent'] ?? '', 180) ?: null,
                    'question_order' => $questionIds,
                    'option_orders' => $optionOrders,
                    'flagged_question_ids' => [],
                    'current_question_index' => 0,
                    'started_at' => now(),
                    'expires_at' => now()->addMinutes($exam->duration_minutes),
                    'is_connected' => true,
                    'last_heartbeat_at' => now(),
                    'total_questions' => count($questionIds),
                ]);
            } else {
                $hadOlderDevice = $session->device_id && $session->device_id !== ($device['device_id'] ?? $session->device_id);
                $session->increment('session_epoch');
                $session->forceFill([
                    'active_socket_token' => Str::random(48),
                    'device_id' => $device['device_id'] ?? $session->device_id,
                    'device_platform' => $device['platform'] ?? $session->device_platform,
                    'user_agent_summary' => Str::limit($device['user_agent'] ?? '', 180) ?: $session->user_agent_summary,
                    'is_connected' => true,
                    'last_heartbeat_at' => now(),
                ])->save();

                if ($hadOlderDevice) {
                    broadcast(new SessionKicked($session->refresh()));
                }
            }

            return $session->refresh()->load(['exam', 'student']);
        });
    }

    public function assertEpoch(ExamSession $session, mixed $epoch): void
    {
        if (! is_numeric($epoch) || (int) $epoch < $session->session_epoch) {
            throw new ConflictHttpException('Sesi ini telah diperbarui di perangkat lain. Silakan muat ulang halaman ujian.');
        }
    }

    public function assertUsable(ExamSession $session): void
    {
        if ($session->isSubmitted()) {
            throw new ConflictHttpException('Ujian sudah dikumpulkan.');
        }

        if ($session->isLocked()) {
            throw new ConflictHttpException('Sesi sedang terkunci. Menunggu Pengawas membuka kunci.');
        }

        if ($session->expires_at?->isPast()) {
            throw new ConflictHttpException('Waktu ujian telah habis.');
        }
    }

    public function recordViolation(ExamSession $session, string $type, ?string $detail = null, ?string $platform = null): SessionViolation
    {
        $violation = SessionViolation::create([
            'exam_session_id' => $session->id,
            'type' => $type,
            'detail' => $detail,
            'device_platform' => $platform ?? $session->device_platform,
            'occurred_at' => now(),
        ]);

        broadcast(new ViolationRecorded($violation->load('session.exam')));

        RealtimeNotification::create([
            'category' => 'violation',
            'severity' => 'warning',
            'title' => 'Pelanggaran siswa tercatat',
            'message' => $detail ?: 'Siswa melakukan aktivitas yang terdeteksi sebagai pelanggaran.',
            'exam_session_id' => $session->id,
            'exam_id' => $session->exam_id,
            'student_name' => $session->student->name,
            'class_name' => $session->student->class_name,
        ]);

        $limit = 3;
        if ($session->isActive() && $session->violations()->count() >= $limit) {
            $this->lock($session, "Pelanggaran mencapai batas {$limit}. Sesi dikunci otomatis.");
            RealtimeNotification::create([
                'category' => 'session_locked',
                'severity' => 'danger',
                'title' => 'Sesi dikunci otomatis',
                'message' => "Pelanggaran telah mencapai batas {$limit}. Sesi menunggu dibuka oleh pengawas.",
                'exam_session_id' => $session->id,
                'exam_id' => $session->exam_id,
                'student_name' => $session->student->name,
                'class_name' => $session->student->class_name,
            ]);
        }

        return $violation;
    }

    public function lock(ExamSession $session, string $reason): ExamSession
    {
        if (! $session->isLocked()) {
            $session->forceFill([
                'status' => SessionStatus::Locked,
                'locked_at' => now(),
                'lock_reason' => $reason,
                'is_connected' => $session->is_connected,
            ])->save();

            broadcast(new SessionStatusChanged($session, SessionStatus::Locked, $reason));
        }

        return $session->refresh();
    }

    public function unlock(ExamSession $session): ExamSession
    {
        if (! $session->isLocked()) {
            return $session;
        }

        $session->extendAfterUnlock();
        $fresh = $session->refresh();
        broadcast(new SessionStatusChanged($fresh, SessionStatus::Active, 'Sesi dibuka kunci oleh Pengawas.'));

        return $fresh;
    }

    public function submit(ExamSession $session): ExamSession
    {
        if ($session->isSubmitted()) {
            return $session;
        }

        $result = $this->scoring->calculate($session);

        $session->forceFill([
            'status' => SessionStatus::Submitted,
            'submitted_at' => now(),
            'score' => $result['score'],
            'correct_count' => $result['correct_count'],
            'total_questions' => $result['total_questions'],
        ])->save();

        broadcast(new SessionStatusChanged($session->refresh(), SessionStatus::Submitted, 'Ujian telah dikumpulkan.'));

        return $session->refresh();
    }
}
