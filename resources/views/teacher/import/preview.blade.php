@extends('layouts.dashboard')

@section('title', 'Pratinjau Impor Soal')

@section('content')
@php
    $valid = collect($items)->filter(fn ($item) => empty($item['warnings']))->values();
    $invalidCount = count($items) - $valid->count();
@endphp
<div class="space-y-4">
    <section class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">{{ $exam->title }} · Sumber {{ $source === 'word' ? 'Word' : 'Excel/CSV' }}</p>
            <h2 class="text-lg font-bold text-slate-900">Hasil Pemeriksaan Impor Soal</h2>
            <p class="text-sm text-slate-500">Soal bermasalah tidak akan dikirim. Perbaiki berkas lalu unggah ulang bila diperlukan.</p>
        </div>
        <a href="{{ route('teacher.import.form', $exam) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Unggah Ulang</a>
    </section>

    <div class="grid grid-cols-3 gap-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Soal</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ count($items) }}</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Valid</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $valid->count() }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-rose-700">Bermasalah</p>
            <p class="mt-1 text-2xl font-bold text-rose-900">{{ $invalidCount }}</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topik</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pertanyaan</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Opsi</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kunci</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Bobot</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $index => $item)
                        <tr>
                            <td class="px-3 py-2 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $item['subject_topic'] ?: '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-900">{{ \Illuminate\Support\Str::limit($item['prompt'] ?: '—', 90) }}</td>
                            <td class="px-3 py-2 text-xs text-slate-700">{{ $item['options'] ? implode(' | ', array_map(fn ($value, $key) => $key.'. '.$value, array_keys($item['options']), $item['options'])) : '—' }}</td>
                            <td class="px-3 py-2 text-sm font-semibold text-emerald-700">{{ $item['correct_option_id'] ?: '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $item['weight'] }}</td>
                            <td class="px-3 py-2 text-sm">
                                @if (! empty($item['warnings']))
                                    <span class="rounded-full bg-rose-50 px-2 py-1 text-xs font-semibold text-rose-700">Tidak valid</span>
                                    <ul class="mt-1 list-disc pl-4 text-xs text-rose-700">
                                        @foreach ($item['warnings'] as $warning)
                                            <li>{{ $warning }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">Siap disimpan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-sm text-slate-500">Berkas tidak mengandung soal yang dapat dibaca.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <form method="POST" action="{{ route('teacher.questions.bulk', $exam) }}" class="flex flex-wrap items-center justify-end gap-2 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        @csrf
        @foreach ($valid as $index => $item)
            <input type="hidden" name="questions[{{ $index }}][subject_topic]" value="{{ $item['subject_topic'] }}">
            <input type="hidden" name="questions[{{ $index }}][prompt]" value="{{ $item['prompt'] }}">
            @if ($item['image_path'])
                <input type="hidden" name="questions[{{ $index }}][image_path]" value="{{ $item['image_path'] }}">
            @endif
            <input type="hidden" name="questions[{{ $index }}][image_caption]" value="{{ $item['image_caption'] ?? '' }}">
            @foreach (['A', 'B', 'C', 'D', 'E'] as $label)
                @if (filled($item['options'][$label] ?? null))
                    <input type="hidden" name="questions[{{ $index }}][options][{{ $label }}]" value="{{ $item['options'][$label] }}">
                @endif
            @endforeach
            <input type="hidden" name="questions[{{ $index }}][correct_option_id]" value="{{ $item['correct_option_id'] }}">
            <input type="hidden" name="questions[{{ $index }}][weight]" value="{{ $item['weight'] }}">
            <input type="hidden" name="questions[{{ $index }}][explanation]" value="{{ $item['explanation'] }}">
        @endforeach
        <a href="{{ route('teacher.exams.questions', $exam) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
        @if ($valid->isNotEmpty())
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Simpan {{ $valid->count() }} Soal</button>
        @endif
    </form>

    @if ($valid->isEmpty())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">Semua soal dalam berkas bermasalah. Tidak ada soal yang dapat disimpan. Perbaiki berkas lalu unggah ulang.</div>
    @endif
</div>
@endsection
