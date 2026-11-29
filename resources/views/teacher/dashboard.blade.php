@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')

@section('content')
<div x-data="cbtNotifications" class="space-y-4">
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Paket Terdekat</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $exams->count() }}</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Sesi Aktif</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $activeCount }}</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700">Sesi Terkunci</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">{{ $lockedCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Kelas Pengawasan</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ count($teacher->supervision_classes ?? []) }}</p>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-900">Notifikasi Langsung</h2>
                    <p class="text-xs text-slate-500">Status sesi dan pelanggaran muncul otomatis tanpa memuat ulang halaman.</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Live</span>
            </div>

            <div class="mt-4 space-y-2">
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

                @forelse ($notifications as $notification)
                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-semibold text-slate-900">{{ $notification->title }}</p>
                            <span class="whitespace-nowrap text-xs text-slate-500">{{ $notification->created_at?->format('d M Y H:i') }}</span>
                        </div>
                        <p class="mt-1 text-slate-700">{{ $notification->message }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $notification->student_name ?? '—' }}
                            @if ($notification->class_name) · {{ $notification->class_name }} @endif
                            @if ($notification->severity) · {{ $notification->severity }} @endif
                        </p>
                    </div>
                @empty
                    <p class="rounded-lg border border-dashed border-slate-300 px-3 py-6 text-center text-sm text-slate-500">Belum ada notifikasi tersimpan.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Paket Ujian Saya</h2>
                <a href="{{ route('teacher.exams.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat semua</a>
            </div>
            <div class="mt-4 space-y-2">
                @forelse ($exams as $exam)
                    <a href="{{ route('teacher.exams.questions', $exam) }}" class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-3 py-2 text-sm hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $exam->title }}</p>
                            <p class="text-xs text-slate-500">{{ $exam->subject }} · Token {{ $exam->token }}</p>
                        </div>
                        <span class="whitespace-nowrap rounded-full px-2 py-1 text-xs font-semibold {{ $exam->isActive() ? 'bg-emerald-50 text-emerald-700' : ($exam->isDraft() ? 'bg-slate-100 text-slate-600' : 'bg-amber-50 text-amber-700') }}">{{ $exam->status?->label() ?? '—' }}</span>
                    </a>
                @empty
                    <p class="rounded-lg border border-dashed border-slate-300 px-3 py-6 text-center text-sm text-slate-500">Belum ada paket ujian.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <div>
                <h2 class="font-bold text-slate-900">Sesi Terbaru</h2>
                <p class="text-xs text-slate-500">Siswa dalam kelas pengawasan Anda.</p>
            </div>
            <a href="{{ route('teacher.proctor.overview') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Buka Pengawasan</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Siswa</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mulai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $session->student?->name ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->student?->class_name ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->exam?->title ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $session->isActive() ? 'bg-emerald-50 text-emerald-700' : ($session->isLocked() ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $session->status?->label() ?? '—' }}</span>
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->started_at?->format('d M Y H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-sm text-slate-500">Belum ada sesi ujian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
