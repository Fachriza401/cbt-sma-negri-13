@extends('layouts.student')

@section('title', 'Dashboard Siswa')

@section('header-action')
    <div class="flex items-center gap-3">
        <form method="POST" action="{{ route('student.logout') }}">
            @csrf
            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:text-red-600">Keluar</button>
        </form>
    </div>
@endsection

@section('content')
    <div class="mb-7 rounded-xl border border-sky-100 bg-sky-50 px-5 py-5">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-800">Portal Siswa</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-950 sm:text-3xl">Halo, {{ $student->name }}</h1>
        <p class="mt-1 text-sm text-slate-500">Kelas {{ $student->class_name }} · NISN {{ $student->nisn }}</p>
    </div>

    <section class="mb-9">
        <div class="mb-3 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-slate-900">Paket Ujian Aktif</h2>
            <span class="rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-800">{{ $exams->count() }} paket</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($exams as $exam)
                <article class="flex min-w-0 flex-col rounded-lg border border-slate-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="truncate text-sm font-bold text-slate-900">{{ $exam->title }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $exam->subject }}</p>
                        </div>
                        <span class="shrink-0 rounded-md bg-sky-50 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-sky-800">Aktif</span>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <dt class="text-slate-400">Durasi</dt>
                            <dd class="mt-0.5 font-semibold text-slate-700">{{ $exam->duration_minutes }} menit</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400">Kelas</dt>
                            <dd class="mt-0.5 font-semibold text-slate-700">{{ filled($exam->target_classes) ? implode(', ', $exam->target_classes) : 'Semua kelas' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-md bg-slate-50 px-3 py-2">
                        <div>
                            <p class="text-[10px] uppercase tracking-wide text-slate-400">Token</p>
                            <code class="text-sm font-bold tracking-widest text-slate-800">{{ $exam->token }}</code>
                        </div>
                        <a href="{{ route('student.join', ['token' => $exam->token]) }}" class="inline-flex min-h-11 shrink-0 items-center rounded-md bg-sky-700 px-3 text-xs font-bold text-white transition hover:bg-sky-800">Masuk Ujian</a>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-600 sm:col-span-2 lg:col-span-3">
                    Belum ada paket ujian aktif untuk kelas Anda.
                </div>
            @endforelse
        </div>
    </section>

    <section>
        <h2 class="mb-3 text-base font-bold text-slate-900">Riwayat Sesi</h2>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            @forelse ($sessions as $session)
                @php
                    $warnaStatus = $session->status->value === 'submitted'
                        ? 'bg-emerald-50 text-emerald-700'
                        : ($session->status->value === 'locked' ? 'bg-amber-50 text-amber-700' : 'bg-sky-50 text-sky-700');
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 last:border-0 sm:px-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $session->exam?->title ?? 'Ujian' }}</p>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $warnaStatus }}">{{ $session->status->label() }}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $session->submitted_at?->format('d M Y H:i') ?? $session->created_at?->format('d M Y H:i') ?? '—' }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-[10px] uppercase tracking-wide text-slate-400">Nilai</p>
                            <p class="text-sm font-bold text-slate-800">{{ is_null($session->score) ? '—' : $session->score }}</p>
                        </div>
                        <a href="{{ route('student.finish', $session) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-emerald-200 hover:text-emerald-700">Detail</a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada sesi ujian yang diikuti.</div>
            @endforelse
        </div>
    </section>
@endsection
