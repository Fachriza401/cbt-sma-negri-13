@extends('layouts.dashboard')

@section('title', 'Rekap Nilai')

@section('content')
<div class="space-y-4">
    <section class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Rekap Nilai Ujian</h2>
            <p class="text-sm text-slate-600">Ringkasan hasil ujian siswa dalam kelas pengawasan Anda.</p>
        </div>
        <a href="{{ route('teacher.recap.export', array_filter($filters)) }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white transition hover:bg-sky-800 active:bg-sky-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-700">Ekspor Excel</a>
    </section>

    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Sesi</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Selesai</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $stats['submitted'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-sky-200 bg-sky-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-sky-700">Berjalan</p>
            <p class="mt-1 text-2xl font-bold text-sky-900">{{ $stats['active'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700">Terkunci</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">{{ $stats['locked'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Nilai Rata-rata</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['average'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Nilai Tertinggi</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $stats['highest'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-rose-700">Nilai Terendah</p>
            <p class="mt-1 text-2xl font-bold text-rose-900">{{ $stats['lowest'] ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Pelanggaran</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['violations'] ?? 0 }}</p>
        </div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('teacher.recap.index') }}" class="grid min-w-0 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="min-w-0">
                <label for="search" class="mb-1 block text-sm font-medium text-slate-700">Pencarian</label>
                <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama, NISN, username" class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div class="min-w-0">
                <label for="grade" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
                <select id="grade" name="grade" class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua tingkat</option>
                    @foreach ($grades as $grade)
                        <option value="{{ $grade }}" @selected(($filters['grade'] ?? '') === $grade)>{{ $grade }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                <select id="class" name="class" class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(($filters['class'] ?? '') === $class)>{{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="room" class="mb-1 block text-sm font-medium text-slate-700">Ruang</label>
                <select id="room" name="room" class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua ruang</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room }}" @selected(($filters['room'] ?? '') === $room)>{{ $room }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="exam_id" class="mb-1 block text-sm font-medium text-slate-700">Paket Ujian</label>
                <select id="exam_id" name="exam_id" class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua paket</option>
                    @foreach ($exams as $exam)
                        <option value="{{ $exam->id }}" @selected(($filters['exam_id'] ?? '') == $exam->id)>{{ $exam->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex min-w-0 flex-wrap items-end gap-2">
                <button type="submit" class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center rounded-md bg-sky-700 px-3 text-sm font-semibold text-white transition hover:bg-sky-800 active:bg-sky-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-700">Terapkan</button>
                <a href="{{ route('teacher.recap.index') }}" class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center rounded-md border border-sky-300 px-3 text-sm font-semibold text-sky-800 transition hover:bg-sky-50 active:bg-sky-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600">Reset</a>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Siswa</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Ruang</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nilai</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Benar / Total</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pelanggaran</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Dikumpulkan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="px-3 py-2 text-sm">
                                <p class="font-medium text-slate-900">{{ $session->student?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $session->student?->nisn ?? '' }}</p>
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->student?->class_name ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->student?->room_name ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm">
                                <p class="text-slate-900">{{ $session->exam?->title ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $session->exam?->subject ?? '' }}</p>
                            </td>
                            <td class="px-3 py-2 text-sm">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $session->isActive() ? 'bg-emerald-50 text-emerald-700' : ($session->isLocked() ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $session->status?->label() ?? '—' }}</span>
                            </td>
                            <td class="px-3 py-2 text-sm font-bold text-slate-900">{{ $session->score ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->correct_count ?? 0 }} / {{ $session->total_questions ?? 0 }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->violations()->count() }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->submitted_at?->format('d M Y H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-3 py-8 text-center text-sm text-slate-500">Tidak ada nilai yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $sessions->links() }}
        </div>
    </section>
</div>
@endsection
