@extends('layouts.dashboard')

@section('title', 'Data Soal')

@section('content')
<section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="border-b border-slate-100 px-4 py-4">
        <h2 class="font-bold text-slate-900">Data Soal Semua Paket</h2>
        <p class="mt-1 text-sm text-slate-600">Periksa pertanyaan dan kunci jawaban yang tersimpan di paket ujian.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] border-collapse">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topik</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pertanyaan</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pilihan</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kunci</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($questions as $question)
                    <tr>
                        <td class="px-3 py-3 text-sm font-semibold text-slate-900">{{ $question->exam?->title ?? 'Paket tidak tersedia' }}</td>
                        <td class="px-3 py-3 text-sm text-slate-700">{{ $question->subject_topic ?: 'Tanpa topik' }}</td>
                        <td class="max-w-xl px-3 py-3 text-sm text-slate-800">{{ \Illuminate\Support\Str::limit(strip_tags($question->prompt), 160) }}</td>
                        <td class="px-3 py-3 text-sm text-slate-700">{{ count($question->options ?? []) }}</td>
                        <td class="px-3 py-3 text-sm font-bold text-sky-800">{{ $question->correct_option_id }}</td>
                        <td class="px-3 py-3">
                            @if ($question->exam)
                                <a href="{{ route('admin.exams.show', $question->exam) }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Buka Paket</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-3 py-10 text-center text-sm text-slate-500">Belum ada soal yang tersimpan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-4 py-3">{{ $questions->links() }}</div>
</section>
@endsection
