<?php

namespace App\Services;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Support\SchoolConfig;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class StudentImportService
{
    public const TEMPLATE_HEADERS = ['NISN', 'Nama Lengkap', 'Kelas', 'Username', 'Password', 'Ruang'];

    public function parse(UploadedFile $file): array
    {
        $rows = $this->readRows($file);
        $valid = [];
        $errors = [];
        $seenNisn = [];
        $seenUsername = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $rowErrors = [];
            $nisn = trim((string) ($row['NISN'] ?? ''));
            $name = trim((string) ($row['Nama Lengkap'] ?? ''));
            $class = trim((string) ($row['Kelas'] ?? ''));
            $username = trim((string) ($row['Username'] ?? ''));
            $password = (string) ($row['Password'] ?? '');
            $room = trim((string) ($row['Ruang'] ?? ''));

            if ($nisn === '') {
                $rowErrors[] = 'NISN wajib diisi';
            } elseif (isset($seenNisn[$nisn]) || Student::query()->where('nisn', $nisn)->exists()) {
                $rowErrors[] = 'NISN duplikat';
            }

            if ($username === '') {
                $rowErrors[] = 'Username wajib diisi';
            } elseif (isset($seenUsername[$username]) || Student::query()->where('username', $username)->exists()) {
                $rowErrors[] = 'Username duplikat';
            }

            if ($name === '') {
                $rowErrors[] = 'Nama Lengkap wajib diisi';
            }

            $schoolClass = SchoolClass::query()->where('name', $class)->first();
            if (! $schoolClass) {
                $rowErrors[] = 'Kelas tidak valid';
            }

            if ($password === '') {
                $rowErrors[] = 'Password wajib diisi';
            }

            if (! SchoolConfig::isValidRoom($room)) {
                $rowErrors[] = 'Ruang tidak valid';
            }

            if ($rowErrors) {
                $errors[] = ['line' => $line, 'errors' => $rowErrors, 'data' => $row];

                continue;
            }

            $seenNisn[$nisn] = true;
            $seenUsername[$username] = true;
            $valid[] = [
                'nisn' => $nisn,
                'name' => $name,
                'class_name' => $class,
                'grade_band' => $schoolClass->grade_level,
                'username' => $username,
                'password' => $password,
                'room_name' => $room ?: null,
            ];
        }

        return [
            'headers' => self::TEMPLATE_HEADERS,
            'total' => count($rows),
            'valid' => $valid,
            'errors' => $errors,
        ];
    }

    public function commit(array $rows): int
    {
        return DB::transaction(function () use ($rows) {
            $count = 0;

            foreach ($rows as $row) {
                Validator::make($row, [
                    'nisn' => ['required', 'string'],
                    'name' => ['required', 'string', 'max:150'],
                    'class_name' => ['required', 'exists:school_classes,name'],
                    'username' => ['required', 'string'],
                    'password' => ['required', 'string', 'min:4'],
                    'room_name' => ['nullable', 'in:'.implode(',', SchoolConfig::ROOMS)],
                ])->validate();
                $row['grade_band'] = SchoolClass::where('name', $row['class_name'])->value('grade_level');

                $seat = (int) (Student::query()->where('room_name', $row['room_name'])->max('seat_number') ?? 0) + 1;

                $student = new Student;
                $student->fill([
                    'nisn' => $row['nisn'],
                    'name' => $row['name'],
                    'class_name' => $row['class_name'],
                    'grade_band' => $row['grade_band'],
                    'username' => $row['username'],
                    'password' => $row['password'],
                    'room_name' => $row['room_name'],
                    'seat_number' => str_pad((string) $seat, 2, '0', STR_PAD_LEFT),
                    'exam_card_number' => 'SMAN13-'.strtoupper(Str::random(8)),
                    'is_active' => true,
                ]);
                $student->setCardPassword($row['password']);
                $student->save();
                $count++;
            }

            return $count;
        });
    }

    protected function readRows(UploadedFile $file): array
    {
        $sheets = Excel::toArray([], $file);
        $sheet = $sheets[0] ?? [];

        if (! $sheet) {
            return [];
        }

        $header = array_shift($sheet);
        $normalized = collect($header)->map(fn ($cell) => Str::of((string) $cell)->trim()->lower()->replace([' ', '_', '-'], '')->toString())->all();

        $map = [
            'nisn' => 'NISN',
            'namalengkap' => 'Nama Lengkap',
            'kelas' => 'Kelas',
            'username' => 'Username',
            'password' => 'Password',
            'ruang' => 'Ruang',
        ];

        return collect($sheet)
            ->filter(fn ($row) => collect($row)->filter(fn ($cell) => filled($cell))->isNotEmpty())
            ->map(function ($row) use ($normalized, $map) {
                $mapped = [];
                foreach ($normalized as $i => $key) {
                    if (isset($map[$key])) {
                        $mapped[$map[$key]] = $row[$i] ?? null;
                    }
                }

                return $mapped;
            })
            ->values()
            ->all();
    }
}
