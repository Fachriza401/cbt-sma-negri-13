<?php

namespace App\Models;

use App\Enums\SessionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSession extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'exam_sessions';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'exam_id',
        'student_id',
        'status',
        'session_epoch',
        'active_socket_token',
        'device_id',
        'device_platform',
        'user_agent_summary',
        'question_order',
        'option_orders',
        'flagged_question_ids',
        'current_question_index',
        'started_at',
        'expires_at',
        'locked_at',
        'submitted_at',
        'is_connected',
        'last_heartbeat_at',
        'lock_reason',
        'score',
        'correct_count',
        'total_questions',
    ];

    protected function casts(): array
    {
        return [
            'status' => SessionStatus::class,
            'question_order' => 'array',
            'option_orders' => 'array',
            'flagged_question_ids' => 'array',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'locked_at' => 'datetime',
            'submitted_at' => 'datetime',
            'last_heartbeat_at' => 'datetime',
            'is_connected' => 'boolean',
            'session_epoch' => 'integer',
            'current_question_index' => 'integer',
            'total_questions' => 'integer',
            'score' => 'integer',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(SessionAnswer::class, 'exam_session_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(SessionViolation::class, 'exam_session_id');
    }

    public function isActive(): bool
    {
        return $this->status === SessionStatus::Active;
    }

    public function isLocked(): bool
    {
        return $this->status === SessionStatus::Locked;
    }

    public function isSubmitted(): bool
    {
        return $this->status === SessionStatus::Submitted;
    }

    public function remainingSeconds(): int
    {
        if ($this->isSubmitted()) {
            return 0;
        }

        $reference = $this->isLocked() && $this->locked_at ? $this->locked_at : now();

        if (! $this->expires_at) {
            return 0;
        }

        return max(0, (int) $reference->diffInSeconds($this->expires_at, false));
    }

    public function extendAfterUnlock(): void
    {
        if (! $this->isLocked() || ! $this->locked_at) {
            return;
        }

        $pausedSeconds = max(0, (int) $this->locked_at->diffInSeconds(now()));
        $this->expires_at = $this->expires_at?->copy()->addSeconds($pausedSeconds);
        $this->locked_at = null;
        $this->status = SessionStatus::Active;
        $this->lock_reason = null;
        $this->save();
    }
}
