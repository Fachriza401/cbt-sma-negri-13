@extends('layouts.dashboard')

@section('title', 'Cetak Kartu Login Siswa')

@section('content')
<div class="space-y-4">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900">Pratinjau Kartu Login Siswa</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $cards->total() }} dari {{ $students->count() }} siswa yang sesuai filter.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ request()->fullUrlWithQuery(['pdf' => 1]) }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Buka PDF</a>
                <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.students.cards') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="student_id" class="mb-1 block text-sm font-medium text-slate-700">Siswa</label>
                <select id="student_id" name="student_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua siswa</option>
                    @foreach ($students as $option)
                        <option value="{{ $option->id }}" @selected((string) ($filters['student_id'] ?? '') === (string) $option->id)>{{ $option->name }} — {{ $option->nisn }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="grade" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
                <select id="grade" name="grade" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua tingkat</option>
                    @foreach ($grades as $grade)
                        <option value="{{ $grade }}" @selected(($filters['grade'] ?? '') === $grade)>{{ $grade }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                <select id="class" name="class" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(($filters['class'] ?? '') === $class)>{{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                <a href="{{ route('admin.students.cards') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        @include('admin.students.card-grid', ['students' => $cards])
        <div class="mt-4 border-t border-slate-100 pt-3">
            {{ $cards->links() }}
        </div>
    </section>
</div>
@endsection
