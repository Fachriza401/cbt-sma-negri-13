<?php

namespace App\Support;

class SchoolConfig
{
    public const GRADES = ['X', 'XI', 'XII'];

    public const ROOMS = [
        'Ruang 1', 'Ruang 2', 'Ruang 3', 'Ruang 4', 'Ruang 5', 'Ruang 6',
        'Ruang 7', 'Ruang 8', 'Ruang 9', 'Ruang 10', 'Ruang 11', 'Ruang 12',
    ];

    public static function gradeBandOf(?string $className): ?string
    {
        if (! $className) {
            return null;
        }

        $first = explode(' ', trim($className))[0] ?? null;

        return in_array($first, self::GRADES, true) ? $first : null;
    }

    public static function isValidRoom(?string $room): bool
    {
        return $room === null || $room === '' || in_array($room, self::ROOMS, true);
    }
}
