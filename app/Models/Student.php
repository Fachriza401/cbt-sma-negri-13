<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

class Student extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'students';

    protected $fillable = [
        'nisn',
        'username',
        'password',
        'card_password_enc',
        'name',
        'class_name',
        'grade_band',
        'exam_card_number',
        'room_name',
        'seat_number',
        'photo_path',
        'is_active',
    ];

    protected $hidden = ['password', 'card_password_enc', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ExamSession::class);
    }

    public function setCardPassword(?string $plain): void
    {
        $this->card_password_enc = filled($plain) ? Crypt::encryptString($plain) : null;
    }

    public function cardPassword(): ?string
    {
        if (empty($this->card_password_enc)) {
            return null;
        }

        try {
            return Crypt::decryptString($this->card_password_enc);
        } catch (\Throwable) {
            return null;
        }
    }
}
