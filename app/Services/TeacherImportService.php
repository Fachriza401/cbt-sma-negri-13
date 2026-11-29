<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class TeacherImportService
{
    public const TEMPLATE_HEADERS = [
        'NIP', 'Nama Lengkap', 'Mata Pelajaran', 'Username', 'Password',
        'Kelas Ngawas', 'Mapel Ngawas', 'Buka Kunci Lintas Mapel',
    ];

    public function parse(UploadedFile $file): array
    {
        $rows = $this->readRows($file);
        $valid = [];
        $errors = [];
        $seenNip = [];
        $seenUsername = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $rowErrors = [];
            $nip = trim((string) ($row['NIP'] ?? ''));
            $name = trim((string) ($row['Nama Lengkap'] ?? ''));
            $subject = trim((string) ($row['Mata Pelajaran'] ?? ''));
            $username = trim((string) ($row['Username'] ?? ''));
            $password = (string) ($row['Password'] ?? '');
            $classes = $this->splitList((string) ($row['Kelas Ngawas'] ?? ''));
            $subjects = $this->splitList((string) ($row['Mapel Ngawas'] ?? ''));
            $cross = filter_var(strtolower(trim((string) ($row['Buka Kunci Lintas Mapel'] ?? ''))), FILTER_VALIDATE_BOOLEAN);

            if ($nip === '') {
                $rowErrors[] = 'NIP wajib diisi';
            } elseif (isset($seenNip[$nip]) || Teacher::query()->where('nip', $nip)->exists()) {
                $rowErrors[] = 'NIP duplikat';
            }

            if ($username === '') {
                $rowErrors[] = 'Username wajib diisi';
            } elseif (isset($seenUsername[$username]) || Teacher::query()->where('username', $username)->exists()) {
                $rowErrors[] = 'Username duplikat';
            }

            if ($name === '') {
                $rowErrors[] = 'Nama Lengkap wajib diisi';
            }

            if (! Subject::query()->where('name', $subject)->exists()) {
                $rowErrors[] = 'Mata Pelajaran tidak valid';
            }

            if ($password === '') {
                $rowErrors[] = 'Password wajib diisi';
            }

            foreach ($classes as $class) {
                if (! SchoolClass::query()->where('name', $class)->exists()) {
                    $rowErrors[] = "Kelas ngawas tidak valid: {$class}";
                }
            }

            foreach ($subjects as $item) {
                if ($item !== 'Semua Mapel' && ! Subject::query()->where('name', $item)->exists()) {
                    $rowErrors[] = "Mapel ngawas tidak valid: {$item}";
                }
            }

            if ($rowErrors) {
                $errors[] = ['line' => $line, 'errors' => $rowErrors, 'data' => $row];

                continue;
            }

            $seenNip[$nip] = true;
            $seenUsername[$username] = true;
            $valid[] = [
                'nip' => $nip,
                'name' => $name,
                'assigned_subject' => $subject,
                'username' => $username,
                'password' => $password,
                'supervision_classes' => $classes,
                'supervision_subjects' => $subjects,
                'allow_cross_subject_unlock' => $cross,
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
            foreach ($rows as $row) {
                $row['supervision_classes'] = collect($row['supervision_classes'] ?? [])->filter()->values()->all();
                $row['supervision_subjects'] = collect($row['supervision_subjects'] ?? [])->filter()->values()->all();
                Validator::make($row, [
                    'nip' => ['required', 'string'],
                    'name' => ['required', 'string', 'max:150'],
                    'assigned_subject' => ['required', 'exists:subjects,name'],
                    'username' => ['required', 'string'],
                    'password' => ['required', 'string', 'min:4'],
                    'supervision_classes' => ['array'],
                    'supervision_classes.*' => ['exists:school_classes,name'],
                    'supervision_subjects' => ['array'],
                    'supervision_subjects.*' => [\Illuminate\Validation\Rule::in(array_merge(['Semua Mapel'], Subject::pluck('name')->all()))],
                    'allow_cross_subject_unlock' => ['boolean'],
                ])->validate();

                Teacher::create([
                    'nip' => $row['nip'],
                    'name' => $row['name'],
                    'assigned_subject' => $row['assigned_subject'],
                    'username' => $row['username'],
                    'password' => $row['password'],
                    'supervision_classes' => $row['supervision_classes'],
                    'supervision_subjects' => $row['supervision_subjects'],
                    'allow_cross_subject_unlock' => $row['allow_cross_subject_unlock'],
                    'is_active' => true,
                ]);
            }

            return count($rows);
        });
    }

    protected function splitList(string $value): array
    {
        return collect(preg_split('/[|;,]/', $value) ?: [])
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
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
            'nip' => 'NIP',
            'namalengkap' => 'Nama Lengkap',
            'mapel' => 'Mata Pelajaran',
            'matapelajaran' => 'Mata Pelajaran',
            'username' => 'Username',
            'password' => 'Password',
            'kelasngawas' => 'Kelas Ngawas',
            'mapelngawas' => 'Mapel Ngawas',
            'bukunkuncilintasmapel' => 'Buka Kunci Lintas Mapel',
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
