<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Login Siswa</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/sman13-crest.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page { size: A4 portrait; margin: 2.5mm; }
        @media print {
            body { margin: 0; padding: 0; background: #fff; }
            .print-hide { display: none !important; }
            .card-grid { display: table; width: 100%; table-layout: fixed; border-spacing: 0; }
            .card-row { display: table-row; }
            .card-cell { display: table-cell; width: 50%; padding: 0 2.5mm 2mm; vertical-align: top; }
            .login-card { box-sizing: border-box; width: 100mm; height: 70mm; overflow: hidden; padding: 2.5mm; break-inside: avoid; page-break-inside: avoid; }
            .student-photo, .photo-placeholder { width: 20mm; height: 30mm; }
        }
    </style>
</head>
<body class="bg-white p-4 text-slate-800">
    <form method="GET" action="{{ route('admin.students.cards.popup') }}" class="print-hide mb-4 grid gap-3 sm:grid-cols-4">
        <div>
            <label for="student_id" class="mb-1 block text-sm font-medium text-slate-700">Siswa</label>
            <select id="student_id" name="student_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                <option value="">Semua siswa</option>
                @foreach ($students as $option)
                    <option value="{{ $option->id }}" @selected((string) ($filters['student_id'] ?? '') === (string) $option->id)>{{ $option->name }} — {{ $option->nisn }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="grade" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
            <select id="grade" name="grade" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                <option value="">Semua tingkat</option>
                @foreach ($grades as $grade)
                    <option value="{{ $grade }}" @selected(($filters['grade'] ?? '') === $grade)>{{ $grade }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
            <select id="class" name="class" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                <option value="">Semua kelas</option>
                @foreach ($classes as $class)
                    <option value="{{ $class }}" @selected(($filters['class'] ?? '') === $class)>{{ $class }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="min-h-11 rounded-lg bg-slate-800 px-4 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
            <a href="{{ route('admin.students.cards.popup') }}" class="min-h-11 content-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    @include('admin.students.card-grid', ['students' => $students])
</body>
</html>
