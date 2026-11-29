@extends('layouts.dashboard')

@section('title', 'Daftar Ujian')

@section('content')
@php
    $examOptions = $sessions->getCollection()->pluck('exam')->filter()->unique('id');
@endphp
<div x-data="cbtNotifications" class="space-y-4">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar Ujian dan Sesi Siswa</h2>
                <p class="text-sm text-slate-500">Pantau sesi dari kelas yang ditugaskan Admin dan buka akses siswa jika sesi terkunci.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Live</span>
            </div>
        </div>

        <div class="mt-4 space-y-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notifikasi Langsung</p>
            <div class="space-y-2">
                <p x-show="items.length === 0" class="text-sm text-slate-500">Belum ada notifikasi baru.</p>
                <template x-for="item in items" :key="item.id">
                    <div class="rounded-lg border px-3 py-2 text-sm" :class="{'border-rose-200 bg-rose-50 text-rose-900': item.severity === 'danger', 'border-amber-200 bg-amber-50 text-amber-900': item.severity === 'warning', 'border-sky-200 bg-sky-50 text-sky-900': item.severity === 'info'}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold" x-text="item.title"></p>
                                <p class="text-xs" x-text="item.message"></p>
                            </div>
                            <button type="button" class="text-xs font-semibold hover:underline" @click="dismiss(item.id)">Tutup</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <form method="GET" action="{{ route('teacher.proctor.overview') }}" class="mt-4 grid gap-3 sm:grid-cols-3">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status Sesi</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                    <option value="locked" @selected(($filters['status'] ?? '') === 'locked')>Terkunci</option>
                    <option value="submitted" @selected(($filters['status'] ?? '') === 'submitted')>Selesai</option>
                </select>
            </div>
            <div>
                <label for="exam_id" class="mb-1 block text-sm font-medium text-slate-700">Paket Ujian</label>
                <select id="exam_id" name="exam_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua paket</option>
                    @if (! empty($filters['exam_id']) && ! $examOptions->contains('id', $filters['exam_id']))
                        <option value="{{ $filters['exam_id'] }}" selected>Paket #{{ $filters['exam_id'] }}</option>
                    @endif
                    @foreach ($examOptions as $exam)
                        <option value="{{ $exam->id }}" @selected(($filters['exam_id'] ?? '') == $exam->id)>{{ $exam->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                <a href="{{ route('teacher.proctor.overview') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[1150px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Siswa</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mulai</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Expire</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pelanggaran</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Progress</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sessions as $session)
                        @php
                            $progress = $session->total_questions > 0
                                ? min(100, (int) round(($session->current_question_index / $session->total_questions) * 100))
                                : 0;
                        @endphp
                        <tr>
                            <td class="px-3 py-2 text-sm">
                                <p class="font-medium text-slate-900">{{ $session->student?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $session->student?->nisn ?? '' }}</p>
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->student?->class_name ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->exam?->title ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $session->isActive() ? 'bg-emerald-50 text-emerald-700' : ($session->isLocked() ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $session->status?->label() ?? '—' }}</span>
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->started_at?->format('d M Y H:i') ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->expires_at?->format('d M Y H:i') ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->violations()->count() }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">
                                <div class="w-28">
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ $progress }}%"></div>
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">{{ $session->current_question_index }}/{{ $session->total_questions }} · {{ $progress }}%</p>
                                </div>
                            </td>
                            <td class="px-3 py-2 text-sm">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($session->isActive())
                                        <form method="POST" action="{{ route('teacher.proctor.lock', $session) }}">
                                            @csrf
                                            <button type="submit" class="font-semibold text-amber-700 hover:underline" onclick="return confirm('Kunci sesi ini? Timer akan dijeda.')">Kunci</button>
                                        </form>
                                    @endif
                                    @if ($session->isLocked())
                                        <form method="POST" action="{{ route('teacher.proctor.unlock', $session) }}">
                                            @csrf
                                            <button type="submit" class="font-semibold text-emerald-700 hover:underline">Buka</button>
                                        </form>
                                    @endif
                                    @if (! $session->isSubmitted())
                                        <form method="POST" action="{{ route('teacher.proctor.submit', $session) }}">
                                            @csrf
                                            <button type="submit" class="font-semibold text-rose-700 hover:underline" onclick="return confirm('Selesaikan ujian siswa ini sekarang?')">Selesai</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-3 py-8 text-center text-sm text-slate-500">Tidak ada sesi yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 p-3 md:hidden">
            @forelse ($sessions as $session)
                @php
                    $progress = $session->total_questions > 0
                        ? min(100, (int) round(($session->current_question_index / $session->total_questions) * 100))
                        : 0;
                @endphp
                <article class="min-w-0 rounded-lg border border-slate-200 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="break-words font-semibold text-slate-900">{{ $session->student?->name ?? '—' }}</h3>
                            <p class="mt-1 break-words text-xs text-slate-600">{{ $session->student?->nisn ?? '' }} · {{ $session->student?->class_name ?? '—' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-1 text-xs font-semibold {{ $session->isActive() ? 'bg-sky-50 text-sky-800' : ($session->isLocked() ? 'bg-amber-50 text-amber-900' : 'bg-slate-100 text-slate-700') }}">{{ $session->status?->label() ?? '—' }}</span>
                    </div>
                    <p class="mt-3 break-words text-sm font-medium text-slate-800">{{ $session->exam?->title ?? '—' }}</p>
                    <dl class="mt-3 grid grid-cols-2 gap-3 text-xs">
                        <div><dt class="text-slate-500">Mulai</dt><dd class="mt-1 text-slate-800">{{ $session->started_at?->format('d M Y H:i') ?? '—' }}</dd></div>
                        <div><dt class="text-slate-500">Berakhir</dt><dd class="mt-1 text-slate-800">{{ $session->expires_at?->format('d M Y H:i') ?? '—' }}</dd></div>
                        <div><dt class="text-slate-500">Pelanggaran</dt><dd class="mt-1 text-slate-800">{{ $session->violations()->count() }}</dd></div>
                        <div><dt class="text-slate-500">Progress</dt><dd class="mt-1 text-slate-800">{{ $session->current_question_index }}/{{ $session->total_questions }} · {{ $progress }}%</dd></div>
                    </dl>
                    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        @if ($session->isActive())
                            <form method="POST" action="{{ route('teacher.proctor.lock', $session) }}">@csrf<button type="submit" onclick="return confirm('Kunci sesi ini? Timer akan dijeda.')" class="min-h-11 rounded-md border border-amber-200 px-3 text-sm font-semibold text-amber-900 hover:bg-amber-50">Kunci</button></form>
                        @endif
                        @if ($session->isLocked())
                            <form method="POST" action="{{ route('teacher.proctor.unlock', $session) }}">@csrf<button type="submit" class="min-h-11 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50">Buka</button></form>
                        @endif
                        @if (! $session->isSubmitted())
                            <form method="POST" action="{{ route('teacher.proctor.submit', $session) }}">@csrf<button type="submit" onclick="return confirm('Selesaikan ujian siswa ini sekarang?')" class="min-h-11 rounded-md border border-rose-200 px-3 text-sm font-semibold text-rose-700 hover:bg-rose-50">Selesai</button></form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="px-2 py-8 text-center text-sm text-slate-600">Tidak ada sesi yang cocok dengan filter.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $sessions->links() }}
        </div>
    </section>
</div>
@endsection
