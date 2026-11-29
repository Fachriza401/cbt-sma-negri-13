@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('header-action')
<form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
    <label for="periode" class="hidden text-xs font-semibold uppercase tracking-wide text-slate-500 sm:inline">Tahun Ajaran / Semester</label>
    <select id="periode" name="periode" aria-label="Tahun Ajaran / Semester" @change="$el.form.submit()" class="min-h-11 rounded-md border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 hover:border-sky-400 focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-100">
        @foreach ($periods as $value => $label)
            <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <noscript><button type="submit" class="min-h-11 rounded-md border border-slate-300 px-3 text-sm font-semibold text-slate-700">Terapkan</button></noscript>
</form>
@endsection

@section('content')
@php
    $tones = [
        'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'sky' => 'border-sky-200 bg-sky-50 text-sky-700',
        'amber' => 'border-amber-200 bg-amber-50 text-amber-700',
        'slate' => 'border-slate-200 bg-slate-50 text-slate-600',
    ];
@endphp
<div x-data="cbtNotifications" class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-2">
        <div>
            <h2 class="text-base font-bold text-slate-900">Ringkasan Portal</h2>
            <p class="mt-1 text-xs text-slate-500">Data ujian periode {{ $periodLabel }}.</p>
        </div>
    </div>

    <section class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6" aria-label="Statistik portal">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="pr-1 text-xs font-medium uppercase tracking-wide text-slate-500">Total Siswa</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="students" /></span></span>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $studentCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="pr-1 text-xs font-medium uppercase tracking-wide text-slate-500">Total Guru</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="teachers" /></span></span>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $teacherCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="pr-1 text-xs font-medium uppercase tracking-wide text-slate-500">Paket Aktif</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="file-check" /></span></span>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $examActive }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="pr-1 text-xs font-medium uppercase tracking-wide text-slate-500">Paket Draft</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="draft" /></span></span>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $examDraft }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="pr-1 text-xs font-medium uppercase tracking-wide text-slate-500">Sesi Berjalan</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="play" /></span></span>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $sessionActive }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="pr-1 text-xs font-medium uppercase tracking-wide text-slate-500">Sesi Terkunci</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="lock" /></span></span>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $sessionLocked }}</p>
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-2" aria-label="Ringkasan data ujian per periode">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Rata-Rata Nilai per Mata Pelajaran</h2>
            <p class="mt-1 text-xs text-slate-500">Nilai dari sesi ujian yang telah selesai.</p>
            <ul class="mt-4 divide-y divide-slate-100">
                @forelse ($scoreLabels as $index => $label)
                    <li class="flex items-center justify-between gap-3 py-3 text-sm">
                        <span class="text-slate-700">{{ $label }}</span>
                        <span class="font-semibold tabular-nums text-slate-900">{{ number_format($scoreValues[$index], 1, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-slate-600">Belum ada nilai ujian pada periode ini.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">Status Peserta Ujian</h2>
                    <p class="mt-1 text-xs text-slate-500">Jumlah peserta menurut status ujian.</p>
                </div>
                <p class="shrink-0 text-xs text-slate-500">Total <span class="font-semibold text-slate-700">{{ $participantTotal }}</span></p>
            </div>
            @if ($participantTotal > 0)
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($statusLabels as $index => $label)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <span class="text-slate-700">{{ $label }}</span>
                            <span class="font-semibold tabular-nums text-slate-900">{{ $statusValues[$index] }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 py-6 text-center text-sm text-slate-600">Belum ada data peserta ujian pada periode ini.</p>
            @endif
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-3 lg:items-stretch" aria-label="Aktivitas ujian">
        <div class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">Notifikasi Terbaru</h2>
                    <p class="text-xs text-slate-500">Notifikasi langsung muncul otomatis saat ada aktivitas ujian.</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Live</span>
            </div>

            <div class="mt-4 max-h-[30rem] flex-1 space-y-2 overflow-y-auto pr-1">
                <template x-for="item in items" :key="item.id">
                    <div class="rounded-lg border px-3 py-2 text-sm" :class="{'border-rose-200 bg-rose-50 text-rose-900': item.severity === 'danger', 'border-amber-200 bg-amber-50 text-amber-900': item.severity === 'warning', 'border-sky-200 bg-sky-50 text-sky-900': item.severity === 'info'}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold" x-text="item.title"></p>
                                <p class="text-xs" x-text="item.message"></p>
                            </div>
                            <button type="button" class="min-h-11 rounded px-2 text-xs font-semibold text-current hover:bg-white/60 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-700" @click="dismiss(item.id)">Tutup</button>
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
                            {{ $notification->student_name ?? 'Tanpa nama' }}
                            @if ($notification->class_name) · {{ $notification->class_name }} @endif
                            @if ($notification->severity) · {{ $notification->severity }} @endif
                        </p>
                    </div>
                @empty
                    <p class="rounded-lg border border-dashed border-slate-300 px-3 py-6 text-center text-sm text-slate-500">Belum ada notifikasi tersimpan.</p>
                @endforelse
            </div>
        </div>

        <div class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">Sesi Ujian Hari Ini</h2>
                    <p class="text-xs text-slate-500">Jadwal aktif dan ujian yang perlu dipantau hari ini.</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700"><span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="sessions" /></span></span>
                </div>
            </div>

            <div class="mt-4 max-h-[30rem] flex-1 space-y-2 overflow-y-auto pr-1">
                @forelse ($todaySessions as $session)
                    @php($tone = $tones[$session['status_tone']] ?? $tones['sky'])
                    <div class="rounded-lg border border-slate-200 p-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $session['title'] }}</p>
                                <p class="mt-1 text-xs text-slate-600">{{ $session['classes'] }}</p>
                                <p class="mt-1 text-xs font-medium text-slate-500">{{ $session['time'] }}</p>
                            </div>
                            <span class="whitespace-nowrap rounded-full border px-2 py-1 text-[11px] font-semibold {{ $tone }}">{{ $session['status'] }}</span>
                        </div>
                        <a href="{{ $session['url'] }}" class="mt-3 inline-flex min-h-11 w-full items-center justify-center rounded-md bg-sky-700 px-3 text-xs font-semibold text-white hover:bg-sky-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">Lihat Token / Pantau</a>
                    </div>
                @empty
                    <p class="rounded-lg border border-dashed border-slate-300 px-3 py-6 text-center text-sm text-slate-500">Belum ada jadwal ujian hari ini.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
