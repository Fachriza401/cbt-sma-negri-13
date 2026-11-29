<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Teacher extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'teachers';

    protected $fillable = [
        'nip',
        'username',
        'password',
        'name',
        'assigned_subject',
        'homeroom_class',
        'supervision_classes',
        'supervision_subjects',
        'allow_cross_subject_unlock',
        'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'supervision_classes' => 'array',
            'supervision_subjects' => 'array',
            'allow_cross_subject_unlock' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function supervisesClass(?string $className): bool
    {
        if (! $className) {
            return false;
        }

        return in_array($className, $this->supervision_classes ?? [], true);
    }

    public function supervisesSubject(?string $subject): bool
    {
        if (! $subject) {
            return false;
        }

        $subjects = $this->supervision_subjects ?? [];

        return in_array('Semua Mapel', $subjects, true) || in_array($subject, $subjects, true);
    }

    public function canUnlockExam(Exam $exam, ?string $studentClassName = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $roomAllowed = $this->supervisesClass($studentClassName);
        $subjectAllowed = $this->supervisesSubject($exam->subject);

        if (! $roomAllowed) {
            return false;
        }

        if ($this->allow_cross_subject_unlock) {
            return true;
        }

        if ($subjectAllowed && ($this->assigned_subject === null || $this->assigned_subject === $exam->subject)) {
            return true;
        }

        return $subjectAllowed && $exam->teacher_id === $this->id;
    }
}
