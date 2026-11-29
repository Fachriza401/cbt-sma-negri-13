<?php

namespace App\Support;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;

class Setting
{
    public const DEFAULTS = [
        'school_name' => 'SMA Negeri 13 Medan',
        'portal_subtitle' => 'Sistem Computer Based Test Anti-Curang',
        'portal_locked' => false,
        'portal_lock_message' => 'Portal ujian sedang ditutup sementara.',
        'allow_student_registration' => false,
        'allow_teacher_registration' => false,
        'allow_student_exam_login' => true,
        'allow_teacher_login' => true,
        'default_max_violations' => 3,
        'latest_broadcast' => [],
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = Cache::rememberForever("setting:{$key}", function () use ($key) {
            $row = SystemSetting::query()->where('key', $key)->first();

            if (! $row || $row->value === null) {
                return self::DEFAULTS[$key] ?? null;
            }

            $decoded = json_decode($row->value, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : $row->value;
        });

        return $value ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function set(string $key, mixed $value): void
    {
        SystemSetting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => json_encode($value, JSON_UNESCAPED_UNICODE)],
        );

        Cache::forget("setting:{$key}");
    }

    public static function forget(string $key): void
    {
        Cache::forget("setting:{$key}");
    }

    public static function all(): array
    {
        $keys = array_unique([...array_keys(self::DEFAULTS), ...SystemSetting::query()->pluck('key')->all()]);

        return collect($keys)->mapWithKeys(fn (string $key) => [$key => self::get($key)])->all();
    }
}
