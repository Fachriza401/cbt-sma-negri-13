<?php

namespace App\Models;

use App\Enums\ExamStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'title',
        'subject',
        'grade_level',
        'target_classes',
        'duration_minutes',
        'max_violations',
        'status',
        'scheduled_date',
        'schedule_order',
        'proctor_name',
        'teacher_id',
        'shuffle_questions',
        'shuffle_options',
        'show_result_immediately',
    ];

    protected function casts(): array
    {
        return [
            'target_classes' => 'array',
            'scheduled_date' => 'date:Y-m-d',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
            'show_result_immediately' => 'boolean',
            'status' => ExamStatus::class,
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ExamSession::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function isDraft(): bool
    {
        return $this->status === ExamStatus::Draft;
    }

    public function isActive(): bool
    {
        return $this->status === ExamStatus::Active;
    }

    public function isEditable(): bool
    {
        return $this->isDraft();
    }

    public function targetsClass(?string $className): bool
    {
        if (empty($this->target_classes)) {
            return true;
        }

        return in_array($className, $this->target_classes, true);
    }

    public function totalWeight(): int
    {
        return (int) $this->questions()->sum('weight');
    }
}
