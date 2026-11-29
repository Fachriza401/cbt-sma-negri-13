<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ScheduleService
{
    public function assertWeekday(CarbonInterface|string|null $date): void
    {
        if (! $date) {
            return;
        }

        $parsed = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        if ($parsed->isWeekend()) {
            throw ValidationException::withMessages([
                'scheduled_date' => 'Jadwal ujian hanya diperbolehkan Senin–Jumat (WIB).',
            ]);
        }
    }
}
