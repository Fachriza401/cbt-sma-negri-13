@extends('layouts.student')

@section('title', 'Selesai Ujian')

@section('content')
    @php
        $labelPelanggaran = [
            'tab_switch' => 'Pindah tab atau aplikasi',
            'focus_lost' => 'Fokus layar hilang',
            'fullscreen_exit' => 'Keluar dari layar penuh',
            'context_menu' => 'Klik kanan diblokir',
            'copy_blocked' => 'Salin diblokir',
            'paste_blocked' => 'Tempel diblokir',
            'cut_blocked' => 'Potong diblokir',
            'devtools' => 'Pintasan DevTools diblokir',
        ];
    @endphp

    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-6 text-center sm:p-8">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-700 text-xl font-bold text-white">✓</span>
            <h1 class="mt-4 text-2xl font-bold text-slate-900">Ujian Selesai</h1>
            <p class="mt-1 text-sm text-slate-600">Jawaban Anda sudah dikumpulkan.</p>
            <span class="mt-4 inline-block rounded-full bg-white px-3 py-1 text-xs font-bold text-emerald-700 shadow-sm">{{ $session->status->label() }}</span>
        </div>

        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Ringkasan Ujian</h2>
            <p class="mt-3 text-lg font-bold text-slate-900">{{ $session->exam?->title ?? 'Ujian' }}</p>
            <p class="text-sm text-slate-500">{{ $session->exam?->subject ?? '—' }}</p>

            <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-slate-100 pt-5 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Jumlah benar</dt>
                    <dd class="mt-1 font-bold text-slate-900">{{ is_null($session->correct_count) ? '—' : $session->correct_count }} / {{ is_null($session->total_questions) ? '—' : $session->total_questions }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Waktu submit</dt>
                    <dd class="mt-1 font-bold text-slate-900">{{ $session->submitted_at?->format('d M Y H:i:s') ?? '—' }}</dd>
                </div>
            </dl>

            @if ($session->exam?->show_result_immediately && ! is_null($session->score))
                <div class="mt-5 flex items-center justify-between rounded-xl bg-emerald-50 px-4 py-3">
                    <span class="text-sm font-semibold text-emerald-800">Nilai akhir</span>
                    <span class="text-2xl font-bold text-emerald-700">{{ $session->score }}</span>
                </div>
            @endif
        </section>

        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Catatan Pelanggaran</h2>
                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-bold text-red-700">{{ $session->violations->count() }}</span>
            </div>

            @forelse ($session->violations->sortByDesc('occurred_at') as $violation)
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $labelPelanggaran[$violation->type] ?? $violation->type }}</p>
                        <p class="text-xs text-slate-500">{{ $violation->detail ?: 'Tidak ada keterangan tambahan.' }}</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $violation->occurred_at?->format('d M Y H:i') ?? '—' }}</span>
                </div>
            @empty
                <p class="mt-3 text-sm text-slate-500">Tidak ada pelanggaran yang tercatat.</p>
            @endforelse
        </section>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('student.dashboard') }}" class="flex-1 rounded-xl bg-emerald-700 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-emerald-800">Kembali ke Dashboard</a>
            <form method="POST" action="{{ route('student.logout') }}" class="flex-1">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600 transition hover:border-red-200 hover:text-red-600">Keluar</button>
            </form>
        </div>
    </div>
@endsection
