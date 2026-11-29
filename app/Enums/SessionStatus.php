<?php

namespace App\Enums;

enum SessionStatus: string
{
    case Active = 'active';
    case Locked = 'locked';
    case Submitted = 'submitted';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Locked => 'Terkunci — Timer Dijeda',
            self::Submitted => 'Selesai',
        };
    }
}
